const express = require("express");
const cors = require("cors");
require("dotenv").config();

const db = require("./config/db");

const sensorRoute = require("./routes/sensorRoute");
const trainingRoute = require("./routes/trainingRoute");

const app = express();

app.use(cors());
app.use(express.json());

app.use("/api/sensor", sensorRoute);
app.use("/api/training", trainingRoute);

app.get("/", (req, res) => {
    res.send("API Monitoring Ayam Berjalan");
});

const PORT = process.env.PORT || 3000;

(async () => {
    try {
        const conn = await db.getConnection();
        console.log("✅ MySQL Connected");
        conn.release();
    } catch (err) {
        console.error(err);
    }
})();

app.listen(PORT, () => {
    console.log(`Server berjalan di http://localhost:${PORT}`);
});