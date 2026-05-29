from flask import Flask
from invenio_db import InvenioDB
from invenio_search import InvenioSearch

app = Flask(__name__)

app.config["SQLALCHEMY_DATABASE_URI"] = \
    "postgresql+psycopg2://invenio:invenio@postgres/invenio"

InvenioDB(app)
InvenioSearch(app)

@app.route("/api/hello")
def hello():
    return {"message": "Hello from Invenio"}