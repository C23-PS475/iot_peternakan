const express = require("express");
const router = express.Router();

const {
    saveSensorData,
    getRealtime,
    getSummary,
    getAlarm,
    getChartData,
    getRfidList
} = require("../controllers/sensorController");

router.post("/", saveSensorData);

router.get("/realtime", getRealtime);

// Dashboard Summary
router.get("/summary", getSummary);

router.get("/alarm", getAlarm);

router.get("/chart/:rfid", getChartData);

router.get("/rfid", getRfidList);

module.exports = router;