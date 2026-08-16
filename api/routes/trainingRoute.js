const express = require("express");
const router = express.Router();

const {
    getTrainingData,
    addTrainingData,
    updateTrainingData,
    deleteTrainingData,
    trainModel
} = require("../controllers/trainingController");

router.get("/", getTrainingData);

router.post("/", addTrainingData);

router.put("/:id", updateTrainingData);

router.delete("/:id", deleteTrainingData);

router.post("/train", trainModel);

module.exports = router;