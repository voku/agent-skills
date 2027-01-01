---
name: linux-strace
description: Diagnose Linux runtime bottlenecks with strace in any program, such as PHP CLI, PHP-FPM, Node, Python, or a compiled binary. Use for slow requests, hanging processes, repeated database/socket I/O, blocking waits, filesystem chatter, DNS/network stalls, lock contention symptoms, and "where is this process spending time?" investigations. Prefer bounded evidence collection before code changes.
license: MIT
metadata:
  author: voku
  version: "2.0.1"
---

# Linux strace runtime profiling

Use `strace` as you know it to see what a process opens, reads, connects to, waits on or retries. Ground the target first: the exact process or command, a reproducible slow action, the environment, and the options `strace --help` lists on that host. With a pool of workers, such as PHP-FPM or Gunicorn, trace the one that serves the reproducible request, not the pool.

Change code only after the trace supports a concrete bottleneck.

### Safety boundary

- Ask for explicit approval before using `sudo`. Never weaken host security (`ptrace_scope`, SELinux/AppArmor, container capabilities) to make attaching work.
- A trace can hold SQL, request payloads, credentials and user data. Write it into a new private directory, never a predictable shared path, and remove it once the evidence is extracted:

  ```bash
  umask 077
  trace_dir="$(mktemp -d "${TMPDIR:-/tmp}/strace.XXXXXX")" &&
    timeout --signal=INT 15s strace -f -ttt -T -yy -s 0 -o "$trace_dir/trace" -p <PID>
  ```

- `-s 0` keeps most payload bytes out; paths and addresses remain. Raise it, or dump payloads (`-e read=`, `-e write=`), only for one known descriptor and only when the question needs content.
- Start with a short capture without a syscall filter: a filter creates false gaps. Narrow it once the hot resource is known.
- Never use `--inject`, `--fault` or return-value manipulation unless fault injection is the explicit task.

### Reading the evidence

- `strace -c` sums system CPU time, not waiting. For latency use `-c -w`, or `-T` per call; a tiny `recvfrom` total without `-w` does not rule out a slow peer.
- A high call count is not a bottleneck. Relate calls to measured duration inside the slow window.
- Repeated I/O on one database socket confirms chatter. It does not prove an N+1 or duplicate SQL: payloads may be binary, encrypted, prepared or truncated. Correlate with query logs or a database profiler, and never invent query text.
- Time between syscalls is userspace CPU or scheduling. The trace only shows that syscalls do not explain it: hand off to `perf`, a sampling profiler of the language, `EXPLAIN`, or a memory profiler instead of widening the capture.
- `strace` slows syscall-heavy workloads. Confirm any improvement again without it.

### Report

```text
TARGET: <process/command and reproduction>
CAPTURE: <bounded strace command>
OBSERVED:
- <timestamp/resource/syscall evidence>
BOTTLENECK:
- <confirmed bottleneck or "not established">
CONFIDENCE:
- confirmed | likely | unknown
NEXT:
- <smallest next measurement or code change>
```

Keep observed syscalls, interpretation and application-level assumptions apart. A proposed code change names the measured waste it removes.

Manual: https://man7.org/linux/man-pages/man1/strace.1.html
