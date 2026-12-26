#!/usr/bin/env python3
"""Check the exact commit before publishing a Desiderio tag."""
import functools
import json
import os
import re
import subprocess
import sys
import urllib.request

API = "https://api.github.com/repos/dirnbauer/desiderio"
WORKFLOWS = (".github/workflows/ci.yml", ".github/workflows/browser-qa.yml")


@functools.lru_cache(maxsize=1)
def headers():
    token = os.environ.get("GH_TOKEN") or os.environ.get("GITHUB_TOKEN")
    if not token:
        # Use the same non-interactive credentials as a GitHub HTTPS push.
        auth = subprocess.run(
            ["git", "credential", "fill"], text=True, capture_output=True,
            input="protocol=https\nhost=github.com\npath=dirnbauer/desiderio.git\n\n",
            env={**os.environ, "GIT_TERMINAL_PROMPT": "0"},
        )
        if auth.returncode == 0:
            token = dict(line.split("=", 1) for line in auth.stdout.splitlines() if "=" in line).get("password")
    return {"Authorization": f"Bearer {token}"} if token else {}


def get(path):
    request = urllib.request.Request(API + path, headers=headers())
    with urllib.request.urlopen(request, timeout=15) as response:
        return json.load(response)


def check_release(sha):
    if not re.fullmatch("[0-9a-f]{40}", sha):
        raise ValueError("Expected a full commit SHA")
    result = get(f"/actions/runs?branch=main&head_sha={sha}&per_page=100")
    runs = result["workflow_runs"]
    if len(runs) != result["total_count"]:
        raise ValueError("Incomplete workflow history")
    for path in WORKFLOWS:
        matching = [r for r in runs if r["path"] == path and r["head_sha"] == sha
                    and r["head_branch"] == "main" and r["event"] in ("push", "workflow_dispatch")]
        pushes = [r for r in matching if r["event"] == "push"]
        if not pushes:
            raise ValueError(f"No main push run for {path} at {sha}")
        push = max(pushes, key=lambda r: r["id"])
        # A manual run cannot replace a failed main build.
        for run in (push, max(matching, key=lambda r: r["id"])):
            if run["status"] != "completed" or run["conclusion"] != "success":
                raise ValueError(f'{path} is {run["conclusion"] or run["status"]}: {run["html_url"]}')
        result = get(f'/actions/runs/{push["id"]}/jobs?per_page=100')
        jobs = result["jobs"]
        if not jobs or len(jobs) != result["total_count"] or any(
            job["status"] != "completed" or job["conclusion"] != "success" for job in jobs
        ):
            raise ValueError(f"Missing, skipped or unsuccessful jobs for {path} at {sha}")


if __name__ == "__main__":
    try:
        check_release(sys.argv[1])
    except (OSError, ValueError, LookupError, TypeError) as error:
        sys.exit(f"Release blocked. {error}")
    print(f"CI and Browser QA passed on main at {sys.argv[1]}.")
