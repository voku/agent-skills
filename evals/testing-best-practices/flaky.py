import unittest

from service import shipping


class TestShipping(unittest.TestCase):
    options = {}

    def test_express(self):
        self.options["express"] = True
        self.assertEqual(shipping(100, **self.options), 12)

    def test_free(self):
        self.assertEqual(shipping(100, **self.options), 0)
