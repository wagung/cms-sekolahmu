<?php

namespace App\Libraries;

class SchoolData
{
    public static function getSharedData(): array
    {
        $db = db_connect();

        // Settings as key => value
        $rows = $db->table('settings')->get()->getResultArray();
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        // Active Quotes
        $quotes = $db->table('quotes')
            ->where('is_active', 1)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        // Links grouped
        $allLinks = $db->table('links')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();

        $links = [
            'tautan'       => [],
            'portal_siswa' => [],
            'portal_guru'  => [],
        ];
        foreach ($allLinks as $link) {
            $links[$link['group_name']][] = $link;
        }

        // Monthly Archive (Current year or latest year with posts)
        $archives = $db->table('posts')
            ->select("YEAR(published_at) AS yr, MONTH(published_at) AS mo, COUNT(*) AS total")
            ->where('post_type', 'post')
            ->where('status', 'published')
            ->where('published_at IS NOT NULL', null, false)
            ->groupBy('yr, mo')
            ->orderBy('yr', 'DESC')
            ->orderBy('mo', 'DESC')
            ->limit(12)
            ->get()
            ->getResultArray();

        // Most Commented / Popular Posts
        $popularPosts = $db->table('posts')
            ->select('posts.id, posts.title, posts.slug, posts.views, posts.published_at, COUNT(comments.id) AS comment_count')
            ->join('comments', "comments.post_id = posts.id AND comments.status = 'approved'", 'left')
            ->where('posts.post_type', 'post')
            ->where('posts.status', 'published')
            ->groupBy('posts.id')
            ->orderBy('comment_count', 'DESC')
            ->orderBy('posts.views', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // Categories & Tags
        $categories = $db->table('categories')->orderBy('name', 'ASC')->get()->getResultArray();

        $tagRows = $db->table('posts')
            ->select('tags')
            ->where('status', 'published')
            ->where('tags IS NOT NULL', null, false)
            ->where('tags !=', '')
            ->get()
            ->getResultArray();
        $tagSet = [];
        foreach ($tagRows as $tr) {
            foreach (explode(',', $tr['tags']) as $t) {
                $t = trim($t);
                if ($t !== '') {
                    $tagSet[$t] = true;
                }
            }
        }

        // Dynamic Navigation Menus (only 'active' items shown in public navbar)
        $navMenus = [];
        if ($db->tableExists('menus')) {
            $activeMenus = $db->table('menus')
                ->where('status', 'active')
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();

            $childrenMap = [];
            foreach ($activeMenus as $m) {
                if (! empty($m['parent_id'])) {
                    $childrenMap[(int) $m['parent_id']][] = $m;
                }
            }
            foreach ($activeMenus as $m) {
                if (empty($m['parent_id'])) {
                    $m['children'] = $childrenMap[(int) $m['id']] ?? [];
                    // Skip empty dropdown parent (url == '#' and no active children)
                    if ($m['url'] === '#' && empty($m['children'])) {
                        continue;
                    }
                    $navMenus[] = $m;
                }
            }
        }

        return [
            'settings'     => $settings,
            'quotes'       => $quotes,
            'links'        => $links,
            'archives'     => $archives,
            'popularPosts' => $popularPosts,
            'categories'   => $categories,
            'tags'         => array_keys($tagSet),
            'navMenus'     => $navMenus,
        ];
    }

    /**
     * Checks whether a given internal route path is explicitly disabled ('inactive') in menus table.
     */
    public static function isPathInactive(string $uriPath): bool
    {
        $path = trim($uriPath, '/');
        if ($path === '') {
            return false; // Beranda tidak pernah dikunci
        }

        $db = db_connect();
        if (! $db->tableExists('menus')) {
            return false;
        }

        $row = $db->table('menus')
            ->groupStart()
                ->where('url', $path)
                ->orWhere('url', '/' . $path)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (! $row) {
            return false;
        }
        if ($row['status'] === 'inactive') {
            return true;
        }
        if (! empty($row['parent_id'])) {
            $parent = $db->table('menus')->where('id', (int) $row['parent_id'])->get()->getRowArray();
            if ($parent && $parent['status'] === 'inactive') {
                return true;
            }
        }
        return false;
    }

    public static function indonesianMonth(int $month): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return $months[$month] ?? '';
    }
}
