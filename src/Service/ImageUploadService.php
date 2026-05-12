<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Filesystem\Filesystem;

class ImageUploadService
{
    private string $uploadsDir;
    private Filesystem $filesystem;

    public function __construct(string $uploadsDir)
    {
        $this->uploadsDir = $uploadsDir;
        $this->filesystem = new Filesystem();
    }

    /**
     * Télécharge une image depuis un fichier
     */
    public function uploadFile(UploadedFile $file): string
    {
        // Créer le répertoire s'il n'existe pas
        if (!$this->filesystem->exists($this->uploadsDir)) {
            $this->filesystem->mkdir($this->uploadsDir, 0755);
        }

        // Générer un nom unique
        $filename = uniqid() . '_' . time() . '.' . $file->guessExtension();
        
        // Déplacer le fichier
        $file->move($this->uploadsDir, $filename);

        // Retourner le chemin relatif
        return '/uploads/products/' . $filename;
    }

    /**
     * Valide une URL d'image
     */
    public function validateImageUrl(string $url): bool
    {
        // Vérifier que c'est une URL valide
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        // Vérifier que l'URL commence par http
        if (!preg_match('~^https?://~', $url)) {
            return false;
        }

        return true;
    }

    /**
     * Obtient le chemin du répertoire d'upload
     */
    public function getUploadsDir(): string
    {
        return $this->uploadsDir;
    }
}
