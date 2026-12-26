import unittest
from unittest.mock import patch

from Build.Scripts import check_release as gate


class ReleaseGateTest(unittest.TestCase):
    def setUp(self):
        self.sha = "a" * 40
        self.runs = [
            dict(id=i, path=path, head_sha=self.sha, head_branch="main", event="push",
                 status="completed", conclusion="success", html_url="example")
            for i, path in enumerate(gate.WORKFLOWS)
        ]
        self.jobs = [dict(status="completed", conclusion="success")]

    def response(self, path):
        if "/jobs?" in path:
            return dict(jobs=self.jobs, total_count=len(self.jobs))
        return dict(workflow_runs=self.runs, total_count=len(self.runs))

    def test_release(self):
        with patch.object(gate, "get", self.response):
            gate.check_release(self.sha)

    def test_fail_closed(self):
        for change in (dict(status="queued", conclusion=None), dict(status="in_progress"),
                       dict(conclusion="failure"), dict(conclusion="cancelled"),
                       dict(head_sha="b" * 40), dict(head_branch="feature"),
                       dict(event="pull_request"), dict(event="workflow_dispatch")):
            with self.subTest(change=change), patch.object(gate, "get", self.response), \
                    patch.dict(self.runs[1], change), self.assertRaises(ValueError):
                gate.check_release(self.sha)

    def test_newer_failure_overrides_success(self):
        self.runs.append(dict(self.runs[0], id=99, conclusion="failure"))
        with patch.object(gate, "get", self.response), self.assertRaises(ValueError):
            gate.check_release(self.sha)

    def test_skipped_job(self):
        self.jobs[0]["conclusion"] = "skipped"
        with patch.object(gate, "get", self.response), self.assertRaises(ValueError):
            gate.check_release(self.sha)

    def test_api_unavailable(self):
        with patch.object(gate, "get", side_effect=OSError), self.assertRaises(OSError):
            gate.check_release(self.sha)
