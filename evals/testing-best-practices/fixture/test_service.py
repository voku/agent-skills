import unittest

from service import shipping


class TestShipping(unittest.TestCase):
    def test_free(self):
        self.assertEqual(shipping(100), 0)
