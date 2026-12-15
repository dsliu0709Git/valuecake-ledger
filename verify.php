<?php
/**
 * Stand-alone verifier for the Value Cake public ledger (no other files needed).
 *   php verify.php ledger.jsonl
 * Checks every entry's sha256 hash chain and Ed25519 signature. Public keys come
 * from the chain itself (unit_create entries), so nothing has to be trusted.
 * Prints the head hash: compare it with HEAD.json and with earlier copies you kept —
 * if history was ever rewritten, an old head will no longer appear in the chain.
 */
declare(strict_types=1);
const GENESIS_PREV = '0000000000000000000000000000000000000000000000000000000000000000';
function canonical(array $r): string
{
    $score = $r['score'] === null || $r['score'] === '' ? '' : number_format((float)$r['score'], 4, '.', '');
    return implode("\n", [(string)$r['seq'], $r['prev_hash'], $r['type'], (string)$r['ts'], $r['rater_uid'] ?? '', $r['target_uid'] ?? '',
        $score, base64_encode((string)$r['comment']), (string)$r['extra']]);
}
$file = $argv[1] ?? 'ledger.jsonl';
$fh = fopen($file, 'r') or exit("cannot open $file\n");
$pub = [];
$prev = null;
$n = 0;
$bad = 0;
$heads = [];
while (($line = fgets($fh)) !== false) {
    if (trim($line) === '') continue;
    $r = json_decode($line, true);
    $seq = (int)$r['seq'];
    $expectPrev = $prev ?? GENESIS_PREV;
    if ($r['prev_hash'] !== $expectPrev) { echo "seq $seq: prev_hash mismatch\n"; $bad++; }
    if (hash('sha256', canonical($r)) !== $r['hash']) { echo "seq $seq: hash mismatch\n"; $bad++; }
    if ($r['type'] === 'unit_create') {
        $ex = json_decode((string)$r['extra'], true);
        if (!empty($ex['pubkey']) && !empty($r['target_uid'])) $pub[$r['target_uid']] = $ex['pubkey'];
    }
    if ($r['type'] !== 'genesis') {
        $pk = $pub[$r['rater_uid']] ?? null;
        if (!$pk || empty($r['sig']) || !sodium_crypto_sign_verify_detached(base64_decode($r['sig']), $r['hash'], base64_decode($pk))) { echo "seq $seq: bad or missing signature\n"; $bad++; }
    }
    $prev = $r['hash'];
    $n++;
}
echo $bad ? "FAILED: $bad problem(s) in $n entries\n" : "OK: $n entries, hash chain and signatures valid\n";
echo "head: $prev\n";
exit($bad ? 1 : 0);
