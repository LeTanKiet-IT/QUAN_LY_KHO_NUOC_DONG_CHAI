<?php
/**
 * Trình tạo PDF đơn giản, không cần Composer.
 * Nhúng font TrueType (Liberation Sans) nên hiển thị đúng tiếng Việt có dấu.
 * Dùng cho FR10 - Xuất file báo cáo: tiêu đề, dòng thông tin lọc và một bảng dữ liệu nhiều trang.
 */
class PdfWriter
{
    private const FONT_FILES = ['R' => 'LiberationSans-Regular.ttf', 'B' => 'LiberationSans-Bold.ttf'];

    private float $pw = 842.0;          // A4 ngang (pt)
    private float $ph = 595.0;
    private float $margin = 36.0;

    /** @var array<string,array> thông tin font đã đọc: bytes, upm, advance[], cmap[], ascent, descent, bbox */
    private array $fonts = [];
    /** @var array<string,array<int,int>> glyph đã dùng: gid => unicode */
    private array $used = ['R' => [], 'B' => []];

    /** @var string[] nội dung từng trang */
    private array $pages = [];
    private string $cur = '';
    private float $y = 0.0;

    public function __construct(?string $fontDir = null)
    {
        $dir = $fontDir ?? dirname(__DIR__) . '/fonts';
        foreach (self::FONT_FILES as $k => $file) {
            $path = $dir . '/' . $file;
            if (!is_file($path)) { throw new RuntimeException('Thiếu tệp font: ' . $file); }
            $this->fonts[$k] = $this->parseFont((string)file_get_contents($path));
        }
    }

    // ------------------------------------------------------------------
    // Đọc font TrueType
    // ------------------------------------------------------------------

    private function parseFont(string $d): array
    {
        $u16 = fn(int $o) => unpack('n', substr($d, $o, 2))[1];
        $s16 = function (int $o) use ($d) { $v = unpack('n', substr($d, $o, 2))[1]; return $v >= 32768 ? $v - 65536 : $v; };
        $u32 = fn(int $o) => unpack('N', substr($d, $o, 4))[1];

        $tag = substr($d, 0, 4);
        if ($tag !== "\x00\x01\x00\x00" && $tag !== 'true') { throw new RuntimeException('Font không phải TrueType.'); }
        $n = $u16(4);
        $tables = [];
        for ($i = 0; $i < $n; $i++) {
            $o = 12 + $i * 16;
            $tables[substr($d, $o, 4)] = [$u32($o + 8), $u32($o + 12)];
        }
        foreach (['head', 'hhea', 'hmtx', 'maxp', 'cmap'] as $need) {
            if (!isset($tables[$need])) { throw new RuntimeException('Font thiếu bảng ' . $need); }
        }
        $head = $tables['head'][0];
        $upm = $u16($head + 18);
        $bbox = [$s16($head + 36), $s16($head + 38), $s16($head + 40), $s16($head + 42)];
        $hhea = $tables['hhea'][0];
        $ascent = $s16($hhea + 4);
        $descent = $s16($hhea + 6);
        $numH = $u16($hhea + 34);
        $hmtx = $tables['hmtx'][0];
        $numGlyphs = $u16($tables['maxp'][0] + 4);

        $adv = [];
        for ($g = 0; $g < $numH; $g++) { $adv[$g] = $u16($hmtx + $g * 4); }
        $last = $numH > 0 ? $adv[$numH - 1] : 0;
        for ($g = $numH; $g < $numGlyphs; $g++) { $adv[$g] = $last; }

        // cmap: ưu tiên (3,10) format 12, rồi (3,1) format 4, rồi (0,*)
        $cm = $tables['cmap'][0];
        $subs = [];
        $nsub = $u16($cm + 2);
        for ($i = 0; $i < $nsub; $i++) {
            $o = $cm + 4 + $i * 8;
            $subs[] = [$u16($o), $u16($o + 2), $cm + $u32($o + 4)];
        }
        $pick = null;
        foreach ([[3, 10], [3, 1], [0, 4], [0, 3]] as [$p, $e]) {
            foreach ($subs as $s) { if ($s[0] === $p && $s[1] === $e) { $pick = $s[2]; break 2; } }
        }
        if ($pick === null) { throw new RuntimeException('Font không có bảng cmap Unicode.'); }

        $map = [];
        $fmt = $u16($pick);
        if ($fmt === 4) {
            $segX2 = $u16($pick + 6);
            $seg = intdiv($segX2, 2);
            $endO = $pick + 14;
            $startO = $endO + $segX2 + 2;
            $deltaO = $startO + $segX2;
            $rangeO = $deltaO + $segX2;
            for ($i = 0; $i < $seg; $i++) {
                $end = $u16($endO + $i * 2); $start = $u16($startO + $i * 2);
                $delta = $s16($deltaO + $i * 2); $ro = $u16($rangeO + $i * 2);
                if ($start === 0xFFFF) { continue; }
                for ($c = $start; $c <= $end; $c++) {
                    if ($ro === 0) { $g = ($c + $delta) & 0xFFFF; }
                    else {
                        $gi = $rangeO + $i * 2 + $ro + ($c - $start) * 2;
                        $g = $u16($gi);
                        if ($g !== 0) { $g = ($g + $delta) & 0xFFFF; }
                    }
                    if ($g !== 0) { $map[$c] = $g; }
                }
            }
        } elseif ($fmt === 12) {
            $ng = $u32($pick + 12);
            for ($i = 0; $i < $ng; $i++) {
                $o = $pick + 16 + $i * 12;
                $sc = $u32($o); $ec = $u32($o + 4); $sg = $u32($o + 8);
                for ($c = $sc; $c <= $ec && $c < 0x10000; $c++) { $map[$c] = $sg + ($c - $sc); }
            }
        } else {
            throw new RuntimeException('Định dạng cmap không được hỗ trợ.');
        }

        return ['bytes' => $d, 'upm' => $upm, 'adv' => $adv, 'cmap' => $map, 'ascent' => $ascent,
                'descent' => $descent, 'bbox' => $bbox];
    }

    // ------------------------------------------------------------------
    // Đo và mã hóa chữ
    // ------------------------------------------------------------------

    private function clean(string $s): string
    {
        $s = (string)preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $s);
        $s = str_replace(["\r\n", "\r", "\t"], ["\n", "\n", ' '], $s);
        if (class_exists('Normalizer')) { $n = Normalizer::normalize($s, Normalizer::FORM_C); if ($n !== false) { $s = $n; } }
        return $s;
    }

    /** @return int[] mã Unicode */
    private function codes(string $s): array
    {
        $out = [];
        foreach (mb_str_split($s, 1, 'UTF-8') as $ch) { $out[] = mb_ord($ch, 'UTF-8'); }
        return $out;
    }

    private function gid(string $f, int $cp): int
    {
        return $this->fonts[$f]['cmap'][$cp] ?? ($this->fonts[$f]['cmap'][0x3F] ?? 0);
    }

    private function width(string $text, float $size, string $f = 'R'): float
    {
        $font = $this->fonts[$f]; $w = 0;
        foreach ($this->codes($text) as $cp) { $w += $font['adv'][$this->gid($f, $cp)] ?? 0; }
        return $w * $size / $font['upm'];
    }

    /** Ngắt dòng theo chiều rộng ô (ngắt theo từ, từ quá dài thì cắt theo ký tự). */
    private function wrap(string $text, float $maxW, float $size, string $f = 'R'): array
    {
        $lines = [];
        foreach (explode("\n", $this->clean($text)) as $para) {
            $words = preg_split('/ +/u', trim($para)) ?: [''];
            $line = '';
            foreach ($words as $w) {
                $try = $line === '' ? $w : $line . ' ' . $w;
                if ($this->width($try, $size, $f) <= $maxW) { $line = $try; continue; }
                if ($line !== '') { $lines[] = $line; $line = ''; }
                // từ dài hơn ô: cắt theo ký tự
                if ($this->width($w, $size, $f) <= $maxW) { $line = $w; continue; }
                $chunk = '';
                foreach (mb_str_split($w, 1, 'UTF-8') as $ch) {
                    if ($chunk !== '' && $this->width($chunk . $ch, $size, $f) > $maxW) { $lines[] = $chunk; $chunk = ''; }
                    $chunk .= $ch;
                }
                $line = $chunk;
            }
            $lines[] = $line;
        }
        return $lines ?: [''];
    }

    private function hex(string $f, string $text): string
    {
        $h = '';
        foreach ($this->codes($text) as $cp) {
            $g = $this->gid($f, $cp);
            $this->used[$f][$g] = $cp;
            $h .= sprintf('%04X', $g);
        }
        return '<' . $h . '>';
    }

    // ------------------------------------------------------------------
    // Vẽ lên trang
    // ------------------------------------------------------------------

    private static function n(float $v): string { return rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.') ?: '0'; }

    private function text(float $x, float $yTop, string $text, float $size, string $f = 'R', array $rgb = [0, 0, 0]): void
    {
        if ($text === '') { return; }
        $base = $this->ph - $yTop - $size * 0.8;
        $this->cur .= sprintf("BT /%s %s Tf %s %s %s rg %s %s Td %s Tj ET\n",
            $f === 'B' ? 'F2' : 'F1', self::n($size), self::n($rgb[0]), self::n($rgb[1]), self::n($rgb[2]),
            self::n($x), self::n($base), $this->hex($f, $text));
    }

    private function rect(float $x, float $yTop, float $w, float $h, array $fill): void
    {
        $this->cur .= sprintf("%s %s %s rg %s %s %s %s re f\n", self::n($fill[0]), self::n($fill[1]), self::n($fill[2]),
            self::n($x), self::n($this->ph - $yTop - $h), self::n($w), self::n($h));
    }

    private function line(float $x1, float $yTop1, float $x2, float $yTop2, array $rgb = [0.75, 0.78, 0.84]): void
    {
        $this->cur .= sprintf("%s %s %s RG 0.5 w %s %s m %s %s l S\n", self::n($rgb[0]), self::n($rgb[1]), self::n($rgb[2]),
            self::n($x1), self::n($this->ph - $yTop1), self::n($x2), self::n($this->ph - $yTop2));
    }

    private function newPage(): void
    {
        if ($this->cur !== '') { $this->pages[] = $this->cur; }
        $this->cur = '';
        $this->y = $this->margin;
    }

    /**
     * Dựng toàn bộ báo cáo.
     * @param string[] $meta    các dòng thông tin dưới tiêu đề
     * @param array    $columns [['label'=>..., 'w'=>trọng số rộng, 'align'=>'L'|'R'|'C'], ...]
     * @param array    $rows    mảng các mảng chuỗi (đã định dạng sẵn), cùng thứ tự cột
     * @return string nội dung tệp PDF
     */
    public function build(string $org, string $title, array $meta, array $columns, array $rows, string $footer): string
    {
        $this->pages = []; $this->cur = ''; $this->used = ['R' => [], 'B' => []];
        $size = 8.5; $pad = 4.0; $lh = $size * 1.25;
        $usable = $this->pw - 2 * $this->margin;
        $totalW = array_sum(array_column($columns, 'w')) ?: 1;
        $cw = [];
        foreach ($columns as $i => $c) { $cw[$i] = $usable * $c['w'] / $totalW; }

        $drawHeader = function () use ($columns, $cw, $size, $pad, $lh) {
            $lines = [];
            $maxL = 1;
            foreach ($columns as $i => $c) {
                $lines[$i] = $this->wrap($c['label'], $cw[$i] - 2 * $pad, $size, 'B');
                $maxL = max($maxL, count($lines[$i]));
            }
            $h = $maxL * $lh + 2 * $pad;
            $this->rect($this->margin, $this->y, array_sum($cw), $h, [0.86, 0.91, 0.98]);
            $x = $this->margin;
            foreach ($columns as $i => $c) {
                foreach ($lines[$i] as $k => $ln) {
                    $tx = $x + $pad;
                    $w = $this->width($ln, $size, 'B');
                    if (($c['align'] ?? 'L') === 'R') { $tx = $x + $cw[$i] - $pad - $w; }
                    elseif (($c['align'] ?? 'L') === 'C') { $tx = $x + ($cw[$i] - $w) / 2; }
                    $this->text($tx, $this->y + $pad + $k * $lh, $ln, $size, 'B', [0.1, 0.18, 0.32]);
                }
                $x += $cw[$i];
            }
            $this->y += $h;
            $this->line($this->margin, $this->y, $this->margin + array_sum($cw), $this->y, [0.45, 0.52, 0.65]);
        };

        $this->newPage();
        // Khối tiêu đề (chỉ trang đầu)
        $this->text($this->margin, $this->y, $org, 9, 'B', [0.35, 0.4, 0.5]);
        $this->y += 16;
        $this->text($this->margin, $this->y, $title, 17, 'B', [0.06, 0.15, 0.3]);
        $this->y += 26;
        foreach ($meta as $m) {
            foreach ($this->wrap($m, $usable, 9) as $ln) { $this->text($this->margin, $this->y, $ln, 9, 'R', [0.25, 0.3, 0.4]); $this->y += 12.5; }
        }
        $this->y += 8;
        $drawHeader();

        $bottom = $this->ph - $this->margin - 18;
        $zebra = false;
        foreach ($rows as $row) {
            $cells = []; $maxL = 1;
            foreach ($columns as $i => $c) {
                $cells[$i] = $this->wrap((string)($row[$i] ?? ''), $cw[$i] - 2 * $pad, $size);
                $maxL = max($maxL, count($cells[$i]));
            }
            $h = $maxL * $lh + 2 * $pad - 2;
            if ($this->y + $h > $bottom) { $this->newPage(); $drawHeader(); $zebra = false; }
            if ($zebra) { $this->rect($this->margin, $this->y, array_sum($cw), $h, [0.97, 0.98, 0.99]); }
            $zebra = !$zebra;
            $x = $this->margin;
            foreach ($columns as $i => $c) {
                foreach ($cells[$i] as $k => $ln) {
                    $tx = $x + $pad;
                    $w = $this->width($ln, $size);
                    if (($c['align'] ?? 'L') === 'R') { $tx = $x + $cw[$i] - $pad - $w; }
                    elseif (($c['align'] ?? 'L') === 'C') { $tx = $x + ($cw[$i] - $w) / 2; }
                    $this->text($tx, $this->y + $pad - 1 + $k * $lh, $ln, $size);
                }
                $x += $cw[$i];
            }
            $this->y += $h;
            $this->line($this->margin, $this->y, $this->margin + array_sum($cw), $this->y);
        }
        if (!$rows) { $this->text($this->margin + $pad, $this->y + 6, 'Không có dữ liệu.', $size); }
        $this->pages[] = $this->cur;
        $this->cur = '';

        // Chân trang (cần biết tổng số trang)
        $total = count($this->pages);
        foreach ($this->pages as $i => $content) {
            $this->cur = '';
            $fy = $this->ph - $this->margin + 2;
            $this->line($this->margin, $fy - 6, $this->pw - $this->margin, $fy - 6);
            $this->text($this->margin, $fy - 1, $footer, 8, 'R', [0.4, 0.45, 0.55]);
            $pg = 'Trang ' . ($i + 1) . '/' . $total;
            $this->text($this->pw - $this->margin - $this->width($pg, 8), $fy - 1, $pg, 8, 'R', [0.4, 0.45, 0.55]);
            $this->pages[$i] = $content . $this->cur;
        }
        $this->cur = '';
        return $this->output();
    }

    // ------------------------------------------------------------------
    // Ghép tệp PDF
    // ------------------------------------------------------------------

    private function output(): string
    {
        $objs = [];                      // số đối tượng => nội dung
        $add = function (string $body) use (&$objs): int { $objs[] = $body; return count($objs); };
        $stream = fn(string $dict, string $data) => "<< $dict /Length " . strlen($data) . " >>\nstream\n" . $data . "\nendstream";

        // 1 = Catalog, 2 = Pages (điền sau)
        $add('');
        $add('');

        $fontRef = [];
        foreach (['R' => 'LiberationSans', 'B' => 'LiberationSans-Bold'] as $k => $name) {
            $font = $this->fonts[$k];
            $s = 1000 / $font['upm'];
            $file = $add($stream('/Filter /FlateDecode /Length1 ' . strlen($font['bytes']), (string)gzcompress($font['bytes'], 6)));
            $desc = $add(sprintf('<< /Type /FontDescriptor /FontName /%s /Flags 32 /FontBBox [%d %d %d %d] /ItalicAngle 0 /Ascent %d /Descent %d /CapHeight %d /StemV %d /FontFile2 %d 0 R >>',
                $name, $font['bbox'][0] * $s, $font['bbox'][1] * $s, $font['bbox'][2] * $s, $font['bbox'][3] * $s,
                $font['ascent'] * $s, $font['descent'] * $s, 0.7 * 1000, $k === 'B' ? 140 : 80, $file));

            ksort($this->used[$k]);
            $w = '';
            foreach ($this->used[$k] as $gid => $cp) { $w .= $gid . ' [' . (int)round(($font['adv'][$gid] ?? 0) * $s) . '] '; }
            $cid = $add(sprintf('<< /Type /Font /Subtype /CIDFontType2 /BaseFont /%s /CIDSystemInfo << /Registry (Adobe) /Ordering (Identity) /Supplement 0 >> /FontDescriptor %d 0 R /DW 600 /W [%s] /CIDToGIDMap /Identity >>',
                $name, $desc, $w));

            // ToUnicode để sao chép / tìm kiếm chữ trong PDF
            $cmap = "/CIDInit /ProcSet findresource begin\n12 dict begin\nbegincmap\n/CIDSystemInfo << /Registry (Adobe) /Ordering (UCS) /Supplement 0 >> def\n/CMapName /Adobe-Identity-UCS def\n/CMapType 2 def\n1 begincodespacerange\n<0000> <FFFF>\nendcodespacerange\n";
            $entries = [];
            foreach ($this->used[$k] as $gid => $cp) { $entries[] = sprintf('<%04X> <%04X>', $gid, $cp); }
            foreach (array_chunk($entries, 100) as $chunk) { $cmap .= count($chunk) . " beginbfchar\n" . implode("\n", $chunk) . "\nendbfchar\n"; }
            $cmap .= "endcmap\nCMapName currentdict /CMap defineresource pop\nend\nend";
            $tu = $add($stream('/Filter /FlateDecode', (string)gzcompress($cmap, 6)));

            $fontRef[$k] = $add(sprintf('<< /Type /Font /Subtype /Type0 /BaseFont /%s /Encoding /Identity-H /DescendantFonts [%d 0 R] /ToUnicode %d 0 R >>', $name, $cid, $tu));
        }

        $pageRefs = [];
        foreach ($this->pages as $content) {
            $c = $add($stream('/Filter /FlateDecode', (string)gzcompress($content, 6)));
            $pageRefs[] = $add(sprintf('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %s %s] /Resources << /Font << /F1 %d 0 R /F2 %d 0 R >> >> /Contents %d 0 R >>',
                self::n($this->pw), self::n($this->ph), $fontRef['R'], $fontRef['B'], $c));
        }
        $objs[0] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objs[1] = '<< /Type /Pages /Kids [' . implode(' ', array_map(fn($r) => $r . ' 0 R', $pageRefs)) . '] /Count ' . count($pageRefs) . ' >>';

        $out = "%PDF-1.5\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [];
        foreach ($objs as $i => $body) {
            $offsets[$i + 1] = strlen($out);
            $out .= ($i + 1) . " 0 obj\n" . $body . "\nendobj\n";
        }
        $xref = strlen($out);
        $out .= "xref\n0 " . (count($objs) + 1) . "\n0000000000 65535 f \n";
        foreach ($offsets as $o) { $out .= sprintf("%010d 00000 n \n", $o); }
        $out .= "trailer\n<< /Size " . (count($objs) + 1) . " /Root 1 0 R /Info << /Producer (Quan ly kho hang - Nhom Dom Dom) >> >>\nstartxref\n" . $xref . "\n%%EOF\n";
        return $out;
    }
}
