import os
from flask import Flask, send_from_directory, redirect

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

app = Flask(__name__)


@app.route("/")
def index():
    return send_from_directory(BASE_DIR, "index.html")


@app.route("/<path:path>")
def serve(path):
    full = os.path.join(BASE_DIR, path)
    if os.path.isdir(full):
        if path.endswith("/"):
            return send_from_directory(full, "index.html")
        return redirect("/" + path + "/")
    return send_from_directory(BASE_DIR, path)


if __name__ == "__main__":
    port = int(os.environ.get("PORT", 5000))
    app.run(host="0.0.0.0", port=port, debug=True)
