<?php

namespace App\Validators;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;

class FileStorageValidator
{
    /**
     * Validate a general document.
     */
    public function validateDocument(UploadedFile $upload): void
    {
        $this->validate($upload, [
            'file' => [
                'required',
                'file',
                'max:10240',
                'mimes:pdf,docx,xlsx,png,jpg,jpeg',
            ],
        ]);
    }

    /**
     * Validate a portal logo.
     */
    public function validatePortalLogo(UploadedFile $image): void
    {
        $this->validate($image, [
            'file' => [
                'required',
                'image',
                'mimes:png,jpg,jpeg',
                'max:2048',
                'dimensions:max_width=1000,max_height=1000',
            ],
        ]);
    }

    /**
     * Validate a user profile picture.
     */
    public function validateUserProfilePicture(UploadedFile $image): void
    {
        $this->validate($image, [
            'file' => [
                'required',
                'image',
                'mimes:png,jpg,jpeg',
                'max:2048',
                'dimensions:max_width=1000,max_height=1000',
            ],
        ]);
    }

    /**
     * Perform the actual validation.
     */
    private function validate(
        UploadedFile $upload,
        array $rules
    ): void {
        Validator::make(
            ['file' => $upload],
            $rules
        )->validate();
    }
}
