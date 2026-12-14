<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Project;

/** Sert les photos téléversées depuis l'admin (stockées en base), avec un long cache navigateur. */
class MediaController extends Controller
{
    public function product(Product $product)
    {
        return $this->respond($product->image_data, $product->image_mime);
    }

    public function project(Project $project)
    {
        return $this->respond($project->image_data, $project->image_mime);
    }

    private function respond(?string $data, ?string $mime)
    {
        abort_unless($data, 404);

        return response(base64_decode($data), 200, [
            'Content-Type' => $mime ?: 'image/jpeg',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
