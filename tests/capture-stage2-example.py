"""Record actual API output from a clean disposable running Stage 2 server."""
import argparse
import json
from urllib.error import HTTPError
from urllib.request import Request, urlopen

parser = argparse.ArgumentParser()
parser.add_argument("base_url")
args = parser.parse_args()

def call(method, path, expected, body=None):
    data = None if body is None else json.dumps(body, separators=(",", ":")).encode()
    headers = {"Content-Type": "application/json"}
    print(f"{method} {path}")
    if data:
        print(data.decode())
    req = Request(args.base_url.rstrip("/") + path, data=data, headers=headers, method=method)
    try:
        with urlopen(req, timeout=10) as reply:
            status, raw = reply.status, reply.read()
    except HTTPError as error:
        status, raw = error.code, error.read()
    print(f"HTTP {status}\n{raw.decode()}\n")
    assert status == expected
    return json.loads(raw)

call("GET", "/health", 200)
assert call("GET", "/api/transactions", 200) == {"batches": []}
call("PUT", "/api/allocation-rules", 200, {"destinations": [
    {"label": "checking", "percentage": 50},
    {"label": "savings", "percentage": 30},
    {"label": "investment", "percentage": 20},
]})
income = call("POST", "/api/incomes", 201, {"amount_cents": 10001, "description": "Rounding test"})
data = {"income_id": income["id"]}
preview = call("POST", "/api/distributions/preview", 200, data)
assert [entry["amount_cents"] for entry in preview["entries"]] == [5001, 3000, 2000]
assert preview["total_cents"] == 10001
call("POST", "/api/transfers/simulate", 401, data)
assert call("GET", "/api/transactions", 200) == {"batches": []}
