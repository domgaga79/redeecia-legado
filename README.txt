PATCH step9 (login fix only)
- Keeps your login.php exactly as-is (no layout changes).
- Replace your existing save.php with this one.
- It supports both schemas:
    * admin_users.senha (legacy plain)
    * admin_users.senha_hash (bcrypt/argon2/md5/sha1/sha256/plain)
  and tolerates whitespace and username case differences.
