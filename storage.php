<?php
declare(strict_types=1);

/**
 * Storage abstraction using JSON file (zero-dependency, works on any PHP 7.4+/8.x).
 */
class DataStore
{
    private string $filePath;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        if (!file_exists($this->filePath)) {
            $this->seedInitialData();
        }
    }

    private function seedInitialData(): void
    {
        $now = date('Y-m-d H:i:s');
        $seed = [
            [
                'id' => uniqid('item_', true),
                'title' => 'ข้อสอบกลางภาค วิชาคณิตศาสตร์ ม.6',
                'category' => 'exam',
                'tag' => 'คณิตศาสตร์ • 2568',
                'description' => 'รวมแนวข้อสอบแคลคูลัส สถิติ และความน่าจะเป็น พร้อมเฉลยละเอียดสำหรับเตรียมสอบ',
                'url' => '',
                'file_name' => '',
                'file_path' => '',
                'favorite' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => uniqid('item_', true),
                'title' => 'Elden Ring: Shadow of the Erdtree',
                'category' => 'game',
                'tag' => 'Action RPG • PC',
                'description' => 'บันทึกข้อมูลบอส จุดเก็บไอเทมสำคัญ และ Build ตัวละครสายเวท/ดาบใหญ่',
                'url' => 'https://store.steampowered.com',
                'file_name' => '',
                'file_path' => '',
                'favorite' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => uniqid('item_', true),
                'title' => 'รวมคำสั่ง Git & Docker ที่ใช้บ่อย',
                'category' => 'other',
                'tag' => 'Dev Notes',
                'description' => 'สรุปคำสั่งพื้นฐานสำหรับการทำงานประจำวัน เช่น git rebase, docker compose up -d',
                'url' => '',
                'file_name' => '',
                'file_path' => '',
                'favorite' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
        $this->writeAll($seed);
    }

    public function getAll(): array
    {
        $raw = file_get_contents($this->filePath);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw ?: '');
        $data = json_decode($raw ?: '[]', true);
        return is_array($data) ? $data : [];
    }

    private function writeAll(array $items): void
    {
        file_put_contents(
            $this->filePath,
            json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
            LOCK_EX
        );
    }

    public function create(array $input): array
    {
        $items = $this->getAll();
        $now = date('Y-m-d H:i:s');
        $newItem = [
            'id' => uniqid('item_', true),
            'title' => trim((string)($input['title'] ?? '')),
            'category' => in_array($input['category'] ?? '', ['exam', 'game', 'other'], true) ? $input['category'] : 'other',
            'tag' => trim((string)($input['tag'] ?? '')),
            'description' => trim((string)($input['description'] ?? '')),
            'url' => trim((string)($input['url'] ?? '')),
            'file_name' => (string)($input['file_name'] ?? ''),
            'file_path' => (string)($input['file_path'] ?? ''),
            'favorite' => !empty($input['favorite']),
            'created_at' => $now,
            'updated_at' => $now,
        ];
        array_unshift($items, $newItem);
        $this->writeAll($items);
        return $newItem;
    }

    public function update(string $id, array $input): ?array
    {
        $items = $this->getAll();
        foreach ($items as &$item) {
            if ($item['id'] === $id) {
                if (isset($input['title'])) {
                    $item['title'] = trim((string)$input['title']);
                }
                if (isset($input['category']) && in_array($input['category'], ['exam', 'game', 'other'], true)) {
                    $item['category'] = $input['category'];
                }
                if (isset($input['tag'])) {
                    $item['tag'] = trim((string)$input['tag']);
                }
                if (isset($input['description'])) {
                    $item['description'] = trim((string)$input['description']);
                }
                if (isset($input['url'])) {
                    $item['url'] = trim((string)$input['url']);
                }
                if (isset($input['favorite'])) {
                    $item['favorite'] = (bool)$input['favorite'];
                }
                if (!empty($input['file_path'])) {
                    $item['file_name'] = (string)($input['file_name'] ?? '');
                    $item['file_path'] = (string)$input['file_path'];
                }
                $item['updated_at'] = date('Y-m-d H:i:s');
                $this->writeAll($items);
                return $item;
            }
        }
        return null;
    }

    public function toggleFavorite(string $id): ?array
    {
        $items = $this->getAll();
        foreach ($items as &$item) {
            if ($item['id'] === $id) {
                $item['favorite'] = empty($item['favorite']);
                $item['updated_at'] = date('Y-m-d H:i:s');
                $this->writeAll($items);
                return $item;
            }
        }
        return null;
    }

    public function delete(string $id): bool
    {
        $items = $this->getAll();
        $filtered = [];
        $deleted = false;
        foreach ($items as $item) {
            if ($item['id'] === $id) {
                $deleted = true;
                if (!empty($item['file_path']) && file_exists(__DIR__ . '/' . $item['file_path'])) {
                    @unlink(__DIR__ . '/' . $item['file_path']);
                }
                continue;
            }
            $filtered[] = $item;
        }
        if ($deleted) {
            $this->writeAll($filtered);
        }
        return $deleted;
    }
}
