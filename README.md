# Value Cake 公開帳本鏡像 / public ledger mirror

這個 repo 每天由 valuecake.com 自動更新，任何人都可以下載、保存、驗證。
This repository is updated daily by valuecake.com. Anyone may copy, keep and verify it.

| 檔案 | 內容 |
|---|---|
| `ledger.jsonl` | 簽章雜湊鏈：開團、推薦、交易信用、參數變更、提案與選票 |
| `forum-votes.jsonl` | 論壇推噓明細（只有會員 ID，沒有姓名） |
| `trust-latest.jsonl` | 最新一次的權重、星等、聲望快照 |
| `HEAD.json` | 這次匯出的筆數與鏈頭雜湊 |
| `verify.php` | 獨立驗證程式：`php verify.php ledger.jsonl` |

**為什麼要鏡像**：鏈頭雜湊每天都留在這裡的 git 歷史裡（也可以被任何人 fork）。如果網站哪天改寫了過去的紀錄，舊的鏈頭就會對不上——連站長也沒辦法偷偷改。

**Why**: every day's head hash stays in this repo's git history (and in every fork). If the site ever rewrote past entries, the old heads would no longer match — not even the owner can change history unnoticed.
