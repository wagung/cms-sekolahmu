<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use App\Models\MenuModel;
use App\Models\PostModel;

/**
 * Controller khusus Administrator (filter role:admin) untuk Manajemen Menu Navigasi Publik
 */
class MenuController extends BaseController
{
    public function index()
    {
        $model = new MenuModel();
        $allMenus = $model->orderBy('parent_id', 'ASC')->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();

        // Susun hierarki induk -> submenu agar mudah dibaca di tabel
        $parents = [];
        $childrenByParent = [];
        foreach ($allMenus as $m) {
            if (empty($m['parent_id'])) {
                $parents[] = $m;
            } else {
                $childrenByParent[(int) $m['parent_id']][] = $m;
            }
        }

        $pages = (new PostModel())
            ->select('title, slug')
            ->where('post_type', 'page')
            ->where('status', 'published')
            ->orderBy('title', 'ASC')
            ->findAll();

        return view('admin/menus', [
            'title'            => 'Manajemen Menu Navigasi',
            'activeMenu'       => 'menus',
            'parents'          => $parents,
            'childrenByParent' => $childrenByParent,
            'totalMenus'       => count($allMenus),
            'pages'            => $pages,
        ]);
    }

    private function sanitizeUrl(string $raw): string
    {
        $url = trim($raw);
        if ($url === '' || $url === '#') {
            return '#';
        }
        // Tolak protokol berbahaya (javascript:, data:, vbscript:)
        if (preg_match('/^\s*(javascript|vbscript|data)\s*:/i', $url)) {
            return '#';
        }
        if (preg_match('#^https?://#i', $url)) {
            return filter_var($url, FILTER_VALIDATE_URL) ? $url : '#';
        }
        return $url === '/' ? '/' : ltrim($url, '/');
    }

    public function store()
    {
        $rules = [
            'title'  => 'required|min_length[2]|max_length[120]',
            'url'    => 'required|max_length[255]',
            'target' => 'required|in_list[_self,_blank]',
            'status' => 'required|in_list[active,hidden,inactive]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $parentId = $this->request->getPost('parent_id');
        $parentId = ($parentId !== null && $parentId !== '') ? (int) $parentId : null;
        $title    = strip_tags(trim((string) $this->request->getPost('title')));
        $icon     = preg_replace('/[^a-zA-Z0-9\-_ ]/', '', trim((string) $this->request->getPost('icon')));

        (new MenuModel())->insert([
            'parent_id'  => $parentId,
            'title'      => $title,
            'url'        => $this->sanitizeUrl((string) $this->request->getPost('url')),
            'icon'       => $icon !== '' ? $icon : null,
            'target'     => $this->request->getPost('target'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'status'     => $this->request->getPost('status'),
        ]);

        AuditLogger::log('MENU_CREATE', 'Menambahkan menu navigasi: ' . $title);
        return redirect()->to('/admin/menus')->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $model = new MenuModel();
        $menu  = $model->find($id);
        if (! $menu) {
            return redirect()->to('/admin/menus')->with('error', 'Menu tidak ditemukan.');
        }

        $rules = [
            'title'  => 'required|min_length[2]|max_length[120]',
            'url'    => 'required|max_length[255]',
            'target' => 'required|in_list[_self,_blank]',
            'status' => 'required|in_list[active,hidden,inactive]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $parentId = $this->request->getPost('parent_id');
        $parentId = ($parentId !== null && $parentId !== '' && (int) $parentId !== $id) ? (int) $parentId : null;
        $title    = strip_tags(trim((string) $this->request->getPost('title')));
        $icon     = preg_replace('/[^a-zA-Z0-9\-_ ]/', '', trim((string) $this->request->getPost('icon')));

        $model->update($id, [
            'parent_id'  => $parentId,
            'title'      => $title,
            'url'        => $this->sanitizeUrl((string) $this->request->getPost('url')),
            'icon'       => $icon !== '' ? $icon : null,
            'target'     => $this->request->getPost('target'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'status'     => $this->request->getPost('status'),
        ]);

        AuditLogger::log('MENU_UPDATE', 'Mengubah menu #' . $id . ': ' . $title . ' (status: ' . $this->request->getPost('status') . ')');
        return redirect()->to('/admin/menus')->with('success', 'Menu "' . $title . '" berhasil diperbarui.');
    }

    public function setStatus(int $id)
    {
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['active', 'hidden', 'inactive'], true)) {
            return redirect()->to('/admin/menus')->with('error', 'Status menu tidak valid.');
        }

        $model = new MenuModel();
        $menu  = $model->find($id);
        if (! $menu) {
            return redirect()->to('/admin/menus')->with('error', 'Menu tidak ditemukan.');
        }

        $model->update($id, ['status' => $status]);
        $labels = ['active' => 'Aktif', 'hidden' => 'Disembunyikan', 'inactive' => 'Tidak Aktif'];
        AuditLogger::log('MENU_STATUS', 'Mengubah status menu "' . $menu['title'] . '" menjadi ' . $status);

        return redirect()->to('/admin/menus')->with('success', 'Status menu "' . $menu['title'] . '" diubah menjadi ' . $labels[$status] . '.');
    }

    public function delete(int $id)
    {
        $model = new MenuModel();
        $menu  = $model->find($id);
        if (! $menu) {
            return redirect()->to('/admin/menus')->with('error', 'Menu tidak ditemukan.');
        }

        // Hapus submenu terlebih dahulu jika ini menu induk
        $model->where('parent_id', $id)->delete();
        $model->delete($id);

        AuditLogger::log('MENU_DELETE', 'Menghapus menu: ' . $menu['title']);
        return redirect()->to('/admin/menus')->with('success', 'Menu "' . $menu['title'] . '" berhasil dihapus.');
    }
}
