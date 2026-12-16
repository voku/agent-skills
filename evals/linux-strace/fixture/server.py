"""Opaque length-fixed peer on a Unix socket: 120 quick replies, reply 77 stalls."""
import os
import socket
import sys
import time

path = sys.argv[1]
if os.path.exists(path):
    os.unlink(path)
listener = socket.socket(socket.AF_UNIX, socket.SOCK_STREAM)
listener.bind(path)
listener.listen(4)
while True:
    peer, _ = listener.accept()
    with peer:
        count = 0
        while True:
            data = b""
            while len(data) < 32:
                chunk = peer.recv(32 - len(data))
                if not chunk:
                    break
                data += chunk
            if len(data) < 32:
                break
            count += 1
            if count == 77:
                time.sleep(1.2)
            peer.sendall(os.urandom(64))
