FROM python:3.12

WORKDIR /app

RUN pip install invenio-app invenio-records-rest \
    invenio-db \
    invenio-search \
    psycopg2-binary

COPY . .

EXPOSE 5000

CMD ["flask", "run", "--host=0.0.0.0"]