<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {

        parent::initController($request, $response, $logger);

    }

    protected function xuLyUploadAnh(string $tenInput, string $thuMucCon, int $maxSizeKb = 2048): array
    {
        $file = $this->request->getFile($tenInput);

        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return [
                'ok'        => true,
                'da_upload' => false,
                'ten_file'  => null,
                'loi'       => null,
            ];
        }

        $rules = [
            $tenInput => [
                'label' => 'Ảnh đại diện',
                'rules' => "uploaded[{$tenInput}]"
                    . "|is_image[{$tenInput}]"
                    . "|mime_in[{$tenInput},image/jpg,image/jpeg,image/png,image/webp]"
                    . "|ext_in[{$tenInput},jpg,jpeg,png,webp]"
                    . "|max_size[{$tenInput},{$maxSizeKb}]",
                'errors' => [
                    'uploaded' => 'Tải ảnh đại diện thất bại. Vui lòng thử lại.',
                    'is_image' => 'File tải lên bắt buộc phải là hình ảnh hợp lệ.',
                    'mime_in'  => 'Chỉ chấp nhận định dạng ảnh JPG, JPEG, PNG hoặc WEBP.',
                    'ext_in'   => 'Đuôi file ảnh chỉ hỗ trợ .jpg, .jpeg, .png hoặc .webp.',
                    'max_size' => 'Dung lượng ảnh không được vượt quá ' . ($maxSizeKb / 1024) . ' MB.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return [
                'ok'        => false,
                'da_upload' => false,
                'ten_file'  => null,
                'loi'       => $this->validator->getError($tenInput) ?: 'File ảnh không hợp lệ.',
            ];
        }

        $thuMucDich = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $thuMucCon;
        if (!is_dir($thuMucDich)) {
            mkdir($thuMucDich, 0755, true);
        }

        $tenFileMoi = $file->getRandomName();
        $file->move($thuMucDich, $tenFileMoi);

        return [
            'ok'        => true,
            'da_upload' => true,
            'ten_file'  => $tenFileMoi,
            'loi'       => null,
        ];
    }

    protected function xoaFileAnh(string $thuMucCon, ?string $tenFile): void
    {
        if (empty($tenFile)) {
            return;
        }

        $duongDan = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $thuMucCon . DIRECTORY_SEPARATOR . basename($tenFile);
        if (is_file($duongDan)) {
            @unlink($duongDan);
        }
    }
}
