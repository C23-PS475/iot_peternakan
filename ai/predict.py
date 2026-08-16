import joblib
import pandas as pd
import sys
import os

MODEL_PATH = os.path.join(
    os.path.dirname(__file__),
    "models",
    "model.pkl"
)

# Load model
data = joblib.load(MODEL_PATH)

model = data["model"]
encoder = data["encoder"]


def predict(temperature, bpm, acceleration):

    input_data = pd.DataFrame([{
        "temperature": temperature,
        "bpm": bpm,
        "acceleration": acceleration
    }])

    result = model.predict(input_data)

    label = encoder.inverse_transform(result)

    return label[0]


if __name__ == "__main__":

    if len(sys.argv) != 4:
        print("Usage: python predict.py temp bpm accel")
        sys.exit(1)

    temperature = float(sys.argv[1])
    bpm = int(sys.argv[2])
    acceleration = float(sys.argv[3])

    hasil = predict(
        temperature,
        bpm,
        acceleration
    )

    print(hasil)