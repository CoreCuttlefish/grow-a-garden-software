#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# ux4c-1e2e
