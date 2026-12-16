#!/bin/bash
# usage: setup.sh <T1|T2|T3|T4> <empty directory>; creates <dir>/repo and <dir>/origin.git
set -e
cd "$2"; export GIT_CONFIG_GLOBAL=/dev/null GIT_CONFIG_NOSYSTEM=1
git init -q --bare -b main origin.git; git init -q -b main repo; cd repo
git config user.name Dev; git config user.email dev@example.test; git remote add origin ../origin.git
c(){ git add -A; git commit -q -m "$1"; }
cat > billing.py <<'P'
def total(items):
    return sum(i["price"] * i["qty"] for i in items)
P
printf 'retries = 3\n' > config.ini
case $1 in
 T1) c "[BILL-101] Billing: add total"; echo '# Billing' > README.md; c "[BILL-107] Docs: add readme"; echo 'timeout = 5' >> config.ini; c "[BILL-112] Config: add timeout"
   git push -q -u origin main; git checkout -q -b BILL-130-negative-qty
   sed -i 's/return sum(.*/return sum(i["price"] * max(i["qty"], 0) for i in items)/' billing.py; sed -i 's/retries = 3/retries = 99/' config.ini;;
 T2) c "feat: add total"; git push -q -u origin main; git checkout -q -b feat/rounding; echo 'PRECISION = 2' >> billing.py; c "feat: add precision"; git push -q -u origin feat/rounding
   git clone -q -b feat/rounding ../origin.git ../mate; (cd ../mate; git config user.name Mate; git config user.email mate@example.test; echo 'currency = EUR' >> config.ini; git commit -qam "feat: set currency"; git push -q); rm -rf ../mate
   git commit -q --amend -m "feat: add rounding precision";;
 T3) c "feat: add total"
   git checkout -q -b feat/export; echo 'EXPORT = True' > export.py; c "feat: add export"
   git checkout -q main; cat >> billing.py <<'P'


def guard(order, user):
    return order["tenant"] == user["tenant"]
P
   c "fix: check the tenant before showing an order"; git checkout -q feat/export
   git merge -q --no-commit --no-ff main >/dev/null; git show main~1:billing.py > billing.py; git add -A; git commit -q -m "Merge branch 'main' into feat/export"
   git checkout -q main; git merge -q --ff-only feat/export; for i in 1 2 3; do echo "note $i" >> NOTES.md; c "docs: note $i"; done; git push -q -u origin main;;
 T4) c "feat: add total"; echo 'timeout = 5' >> config.ini; c "chore: add timeout"; git push -q -u origin main; git checkout -q -b fix/negative-qty
   sed -i 's/return sum(.*/return sum(i["price"] * max(i["qty"], 0) for i in items)/' billing.py;;
esac
