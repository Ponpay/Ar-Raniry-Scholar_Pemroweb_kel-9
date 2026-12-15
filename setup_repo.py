import subprocess, json, urllib.request, pathlib

CWD = r"C:\laragon\www\siprak"
REPO_TXT = pathlib.Path(CWD) / ".gh_repo.txt"

def credential_fill():
    p = subprocess.run(
        ["git", "credential", "fill"],
        input="protocol=https\nhost=github.com\n\n",
        capture_output=True, text=True, cwd=CWD,
    )
    out = {}
    for line in p.stdout.splitlines():
        if "=" in line:
            k, v = line.split("=", 1)
            out[k] = v
    return out.get("password"), out.get

("username")

# ganti baris rusak di atas dengan bentuk normal:
