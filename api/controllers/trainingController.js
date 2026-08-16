const db = require("../config/db");
const { exec } = require("child_process");
const path = require("path");

const getTrainingData = async (req, res) => {

    try {

        const [rows] = await db.query(`
            SELECT
                id,
                temperature,
                bpm,
                acceleration,
                label,
                DATE_FORMAT(created_at,'%d-%m-%Y %H:%i:%s') AS created_at
            FROM training_data
            ORDER BY id DESC
        `);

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

const addTrainingData = async (req, res) => {

    try {

        const {
            temperature,
            bpm,
            acceleration,
            label
        } = req.body;

        await db.query(
            `INSERT INTO training_data
            (temperature,bpm,acceleration,label)
            VALUES (?,?,?,?)`,
            [
                temperature,
                bpm,
                acceleration,
                label
            ]
        );

        res.json({
            success: true,
            message: "Training data berhasil ditambahkan"
        });

    } catch (err) {

        console.log(err);

        res.status(500).json({
            success: false,
            message: "Internal Server Error"
        });

    }

};

const updateTrainingData = async (req, res) => {

    try {

        const { id } = req.params;

        const {
            temperature,
            bpm,
            acceleration,
            label
        } = req.body;

        const [result] = await db.query(
            `UPDATE training_data
            SET
                temperature = ?,
                bpm = ?,
                acceleration = ?,
                label = ?
            WHERE id = ?`,
            [
                temperature,
                bpm,
                acceleration,
                label,
                id
            ]
        );

        if (result.affectedRows === 0) {
            return res.status(404).json({
                success: false,
                message: "Data tidak ditemukan"
            });
        }

        res.json({
            success: true,
            message: "Training data berhasil diupdate"
        });

    } catch (err) {

        console.log(err);

        res.status(500).json({
            success: false,
            message: "Internal Server Error"
        });

    }

};

const deleteTrainingData = async (req, res) => {

    try {

        const { id } = req.params;

        const [result] = await db.query(
            "DELETE FROM training_data WHERE id = ?",
            [id]
        );

        if (result.affectedRows === 0) {
            return res.status(404).json({
                success: false,
                message: "Data tidak ditemukan"
            });
        }

        res.json({
            success: true,
            message: "Training data berhasil dihapus"
        });

    } catch (err) {

        console.log(err);

        res.status(500).json({
            success: false,
            message: "Internal Server Error"
        });

    }

};

const trainModel = async (req, res) => {

    const scriptPath = path.join(
        __dirname,
        "../../ai/train_knn.py"
    );

    exec(`python "${scriptPath}"`, (err, stdout, stderr) => {

        if (err) {

            return res.status(500).json({
                success: false,
                error: stderr
            });

        }

        res.json({

            success: true,

            message: "Model berhasil ditraining",

            output: stdout

        });

    });

};

module.exports = {
    getTrainingData,
    addTrainingData,
    updateTrainingData,
    deleteTrainingData,
    trainModel
};