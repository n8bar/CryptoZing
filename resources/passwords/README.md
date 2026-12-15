# Password lists

Lists the password rules check against, kept in the app so a check sends nothing anywhere. One entry per line, lowercase, sorted, unique.

## leaked.txt

The NCSC's top 100,000 passwords from Have I Been Pwned, as mirrored by [SecLists](https://github.com/danielmiessler/SecLists/blob/master/Passwords/Common-Credentials/100k-most-used-passwords-NCSC.txt) (the NCSC's own download is gone). Pwned Passwords by Troy Hunt, [haveibeenpwned.com](https://haveibeenpwned.com), CC BY 4.0.

```sh
curl -sL <mirror raw URL> | tr -d '\r' | tr '[:upper:]' '[:lower:]' | grep -v '^$' | LC_ALL=C sort -u > leaked.txt
```

## words.txt

English words of three or more letters from the English Speller Database, size 60, US spelling, generated at [app.aspell.net/create](https://app.aspell.net/create).

```sh
curl -sL '<create URL, format=inline>' | sed '1,/^---$/d' | tr '[:upper:]' '[:lower:]' | grep -E '^[a-z]{3,}$' | LC_ALL=C sort -u > words.txt
```

Copyright 2000-2026 by Kevin Atkinson

Permission to use, copy, modify, distribute, and sell any part of the English
Speller Database (ESDB, previously known as SCOWLv2), or word lists
created from it, is hereby granted without fee, provided that the above
copyright notice appears in all copies and that both the above copyright
notice and this notice appear in supporting documentation.  Kevin Atkinson
makes no representations about the suitability of this database for any
purpose.  It is provided "as is" without express or implied warranty.
