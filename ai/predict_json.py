import joblib
import pandas as pd
import sys
import json
import os

MODEL_PATH = os.path.join(
    os.path.dirname(__file__),
    "models",
    "model.pkl"
)

data = joblib.load(MODEL_PATH)

model = data["model"]

encoder = data["encoder"]


temperature = float(sys.argv[1])

bpm = int(sys.argv[2])

acceleration = float(sys.argv[3])


input_data = pd.DataFrame([{

    "temperature": temperature,

    "bpm": bpm,

    "acceleration": acceleration

}])


result = model.predict(input_data)

label = encoder.inverse_transform(result)[0]

print(json.dumps({

    "status": label

}))