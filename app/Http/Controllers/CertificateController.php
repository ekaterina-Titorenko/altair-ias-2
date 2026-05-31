<?php

namespace App\Http\Controllers;

use App\Models\Certificate;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = Certificate::with([
            'learningResult.enrollment.student.person',
            'learningResult.enrollment.group.course.educationalProgram',
        ])
            ->orderBy('certificate_id')
            ->get();

        return view('certificates.index', compact('certificates'));
    }

    public function show($id)
    {
        $certificate = Certificate::with([
            'learningResult.enrollment.student.person',
            'learningResult.enrollment.group.course.educationalProgram',
        ])->findOrFail($id);

        return view('certificates.show', compact('certificate'));
    }
}