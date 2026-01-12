<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';
    protected $primaryKey = 'kode_barang';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'satuan',
        'harga_jual',
        'tanggal',
        'stok',
        'foto',
    ];

    // Upload / ganti foto
    public function handleUploadFoto(\Illuminate\Http\Request $request, bool $deleteOld = false): void
    {
        $dest = base_path('../public/photos');
        if (!is_dir($dest)) {
            @mkdir($dest, 0777, true);
        }

        // 1) Upload file biasa
        if ($request->hasFile('foto')) {
            if ($deleteOld && $this->foto) {
                $old = base_path('../public/' . $this->foto);
                if (is_file($old)) @unlink($old);
            }

            $file = $request->file('foto');
            $ext  = strtolower($file->getClientOriginalExtension());
            if ($ext === 'jpeg') $ext = 'jpg';

            $name = date('Ymd_His') . '_' . \Illuminate\Support\Str::random(5) . '.' . $ext;
            $file->move($dest, $name);

            $this->foto = 'photos/' . $name;
            $this->save();
            return;
        }

        // 2) Foto dari kamera (base64)
        if ($request->filled('foto_webcam')) {
            if ($deleteOld && $this->foto) {
                $old = base_path('../public/' . $this->foto);
                if (is_file($old)) @unlink($old);
            }

            $dataUrl = $request->input('foto_webcam');
            if (preg_match('/^data:image\/(\w+);base64,/', $dataUrl, $m)) {
                $ext = strtolower($m[1]); if ($ext === 'jpeg') $ext = 'jpg';
                $data = substr($dataUrl, strpos($dataUrl, ',') + 1);
                $data = base64_decode($data);
                if ($data !== false) {
                    $name = date('Ymd_His') . '_' . \Illuminate\Support\Str::random(5) . '.' . $ext;
                    file_put_contents($dest . DIRECTORY_SEPARATOR . $name, $data);
                    $this->foto = 'photos/' . $name;
                    $this->save();
                }
            }
        }
    }
}
