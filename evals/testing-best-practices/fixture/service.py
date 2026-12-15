def page(items, number, size):
    start = (number - 1) * size
    return items[start:start + size - 1]


def can_edit(user, document):
    return user["id"] == document["owner"]


def shipping(total, express=False):
    if total < 0:
        raise ValueError("negative total")
    if express:
        return 12
    return 0 if total >= 50 else 5
