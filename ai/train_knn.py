import pymysql
import pandas as pd
import joblib
import os

from sklearn.neighbors import KNeighborsClassifier
from sklearn.preprocessing import LabelEncoder
from dotenv import load_dotenv

BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ENV_PATH = os.path.join(BASE_DIR, "api", ".env")


load_dotenv(ENV_PATH)


DB_HOST = os.getenv("DB_HOST")
DB_USER = os.getenv("DB_USER")
DB_PASSWORD = os.getenv("DB_PASSWORD")
DB_NAME = os.getenv("DB_NAME")


MODEL_PATH = "ai/models/model.pkl"


def get_training_data():

    conn = pymysql.connect(
        host=DB_HOST,
        user=DB_USER,
        password=DB_PASSWORD,
        database=DB_NAME
    )


    query = """
        SELECT 
            temperature,
            bpm,
            acceleration,
            label
        FROM training_data
    """


    df = pd.read_sql(query, conn)

    conn.close()

    return df



def train_model():

    print("Mengambil data training...")


    df = get_training_data()


    if len(df) < 3:
        print("Data training kurang!")
        return


    print("\nData Training:")
    print(df)



    # fitur AI
    X = df[
        [
            "temperature",
            "bpm",
            "acceleration"
        ]
    ]


    # label
    y = df["label"]


    # ubah label jadi angka
    encoder = LabelEncoder()

    y_encoded = encoder.fit_transform(y)



    # KNN
    model = KNeighborsClassifier(
        n_neighbors=3
    )


    model.fit(
        X,
        y_encoded
    )


    # simpan model + encoder
    data_model = {

        "model": model,

        "encoder": encoder

    }


    os.makedirs(
        "ai/models",
        exist_ok=True
    )


    joblib.dump(
        data_model,
        MODEL_PATH
    )


    print("\n======================")
    print("Training berhasil")
    print("======================")
    print("Model disimpan :", MODEL_PATH)



if __name__ == "__main__":

    train_model()