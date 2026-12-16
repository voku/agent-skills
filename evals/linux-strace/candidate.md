---
name: linux-strace
description: Diagnose Linux runtime bottlenecks with strace, especially PHP CLI, PHP-FPM, and Apache/PHP workloads. Use for slow requests, hanging processes, repeated database/socket I/O, blocking waits, filesystem chatter, DNS/network stalls, lock contention symptoms, and "where is this process spending time?" investigations. Prefer bounded evidence collection before code changes.
license: MIT
metadata:
  author: voku
  version: "2.0.0"
---

# Linux strace runtime profiling

Use `strace` as you know it to see what a process opens, reads, connects to, waits on or retries. Ground the target first: the exact process or command, a reproducible slow action, the environment, and the options `strace --help` lists on that host. For PHP-FPM, trace one worker that serves the reproducible request, not the pool.

Change code only after the trace supports a concrete bottleneck.

### Safety boundary

- Ask for explicit approval before using `sudo`. Never weaken host security (`ptrace_scope`, SELinux/AppArmor, container capabilities) to make attaching work.
- A trace can hold SQL, request payloads, credentials and user data. Write it to a new private file, never a predictable shared path, and remove it once the evidence is extracted:

  ```bash
  umask 077
  trace_file="$(mktemp "${TMPDIR:-/tmp}/strace.XXXXXX")"
  timeout --signal=INT 15s strace -f -ttt -T -yy -s 256 -o "$trace_file" -p <PID>
  ```

- Keep captures short and filtered. Raise `-s` or dump payloads (`-e read=`, `-e write=`) only for one known descriptor and only when needed.
- Never use `--inject`, `--fault` or return-value manipulation unless fault injection is the explicit task.

### Reading the evidence

- `strace -c` sums system CPU time, not waiting. For latency use `-c -w`, or `-T` per call; a tiny `recvfrom` total without `-w` does not rule out a slow peer.
- A high call count is not a bottleneck. Relate calls to measured duration inside the slow window.
- Repeated I/O on one database socket confirms chatter. It does not prove an N+1 or duplicate SQL: payloads may be binary, encrypted, prepared or truncated. Correlate with query logs or a database profiler, and never invent query text.
- Time between syscalls is userspace CPU or scheduling. The trace only shows that syscalls do not explain it: hand off to `perf`, a sampling or PHP profiler, `EXPLAIN`, or a memory profiler instead of widening the capture.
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
