const db = require("../config/db");
const { execSync } = require("child_process");
const path = require("path");

const saveSensorData = async (req, res) => {

    try {

        const { data } = req.body;

        if (!Array.isArray(data) || data.length === 0) {
            return res.status(400).json({
                success: false,
                message: "Data harus berupa array"
            });
        }

        const values = data.map(item => ([
            item.rfid_tag,
            item.temperature,
            item.bpm,
            item.acceleration
        ]));

        const sql = `
            INSERT INTO sensor_data
            (rfid_tag, temperature, bpm, acceleration)
            VALUES ?
        `;

        const [result] = await db.query(sql, [values]);
        const script = path.join(
    __dirname,
    "../../ai/predict_json.py"
);

        const latestSql = `
    INSERT INTO sensor_latest
    (rfid_tag, temperature, bpm, acceleration)
    VALUES (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
        temperature = VALUES(temperature),
        bpm = VALUES(bpm),
        acceleration = VALUES(acceleration),
        updated_at = CURRENT_TIMESTAMP
`;

for (const item of data) {

    // Jalankan AI
    const output = execSync(
        `python "${script}" ${item.temperature} ${item.bpm} ${item.acceleration}`
    );

    const prediction = JSON.parse(output.toString());

    console.log(prediction);

    // Simpan status AI 
    await db.query(
        `
        INSERT INTO health_status
        (rfid_tag, status)

        VALUES (?, ?)

        ON DUPLICATE KEY UPDATE
            status = VALUES(status),
            updated_at = CURRENT_TIMESTAMP
        `,
        [
            item.rfid_tag,
            prediction.status
        ]
    );

    // Update realtime
    await db.query(
        latestSql,
        [
            item.rfid_tag,
            item.temperature,
            item.bpm,
            item.acceleration
        ]
    );

}

      res.json({
    success: true,
    message: "Data sensor berhasil diproses AI",
    history_inserted: result.affectedRows,
    latest_updated: data.length
});

    } catch (err) {

        console.log(err);

        res.status(500).json({
            success: false,
            message: "Internal Server Error"
        });

    }

};

const getRealtime = async (req, res) => {

    try {

const sql = `
    SELECT
        sl.rfid_tag,
        sl.temperature,
        sl.bpm,
        sl.acceleration,
        hs.status,
        DATE_FORMAT(sl.updated_at,'%d-%m-%Y %H:%i:%s') AS updated_at
    FROM sensor_latest sl
    LEFT JOIN health_status hs
        ON sl.rfid_tag = hs.rfid_tag
    ORDER BY sl.rfid_tag ASC
`;

        const [rows] = await db.query(sql);

        res.json({
            success: true,
            total: rows.length,
            data: rows
        });

    } catch (err) {

        console.error(err);

        res.status(500).json({
            success: false,
            message: "Internal Server Error"
        });

    }

};

const getSummary = async (req, res) => {

    try {

        const sql = `
            SELECT
                (SELECT COUNT(*) FROM sensor_latest) AS totalAyam,
                SUM(CASE WHEN status='Healthy' THEN 1 ELSE 0 END) AS healthy,
                SUM(CASE WHEN status='Sick' THEN 1 ELSE 0 END) AS sick
            FROM health_status
        `;

        const [rows] = await db.query(sql);

        res.json({
            success: true,
            data: rows[0]
        });

    } catch (err) {

        console.log(err);

        res.status(500).json({
            success: false,
            message: "Internal Server Error"
        });

    }

};

const getAlarm = async (req, res) => {

    try {

        const sql = `
        SELECT
        hs.rfid_tag,
        hs.status,
        DATE_FORMAT(sl.updated_at,'%d-%m-%Y %H:%i:%s') AS updated_at
        FROM health_status hs
        JOIN sensor_latest sl
        ON hs.rfid_tag = sl.rfid_tag
        WHERE hs.status='Warning'
        `;

        const [rows] = await db.query(sql);

        res.json({
            success: true,
            total: rows.length,
            data: rows
        });

    } catch (err) {

        console.log(err);

        res.status(500).json({
            success: false,
            message: "Internal Server Error"
        });

    }

};

const getChartData = async (req, res) => {

    try {

        const { rfid } = req.params;

        const sql = `
            SELECT
                DATE_FORMAT(created_at,'%H:%i') AS waktu,
                temperature,
                bpm,
                acceleration
            FROM sensor_data
            WHERE rfid_tag = ?
            AND created_at >= NOW() - INTERVAL 1 DAY
            ORDER BY created_at ASC
        `;

        const [rows] = await db.query(sql, [rfid]);

        res.json({
            success: true,
            total: rows.length,
            data: rows
        });

    } catch (err) {

        console.log(err);

        res.status(500).json({
            success: false,
            message: "Internal Server Error"
        });

    }

};

const getRfidList = async (req, res) => {

    try {

        const [rows] = await db.query(`
            SELECT rfid_tag
            FROM sensor_latest
            ORDER BY rfid_tag ASC
        `);

        res.json({
            success: true,
            data: rows
        });

    } catch(err){

        res.status(500).json({
            success:false
        });

    }

};

module.exports = {
    saveSensorData,
    getRealtime,
    getSummary,
    getAlarm,
    getChartData,
    getRfidList
};