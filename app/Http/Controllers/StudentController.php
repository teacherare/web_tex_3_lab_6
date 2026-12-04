<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class StudentController extends Controller
{
    private const FILE_FIELDS = [
        'card_photo' => 'students/cards',
        'profile_photo' => 'students/profiles',
    ];

    public function index()
    {
        $students = Student::orderByDesc('id')->get();

        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $this->saveStudent($request);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student information was added successfully.');
    }

    public function edit(Student $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $this->saveStudent($request, $student);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student information was updated successfully.');
    }

    public function destroy(Student $student)
    {
        $paths = [];

        foreach (self::FILE_FIELDS as $field => $directory) {
            if ($student->$field) {
                $paths[] = $student->$field;
            }
        }

        if ($student->delete() === false) {
            throw new RuntimeException('Record could not be deleted.');
        }

        $this->deleteFiles($paths);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student information was deleted successfully.');
    }

    private function validateStudent(Request $request): array
    {
        return $request->validate([
            'category' => 'required|in:bachelor,master,other',
            'name' => 'required|string|max:150',
            'card_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'short_description' => 'nullable|string',
            'profile_description' => 'nullable|string',
        ]);
    }

    private function saveStudent(Request $request, ?Student $student = null): void
    {
        $validated = $this->validateStudent($request);
        $newFiles = [];
        $oldFiles = [];

        try {
            foreach (self::FILE_FIELDS as $field => $directory) {
                // Keep the previous image if no replacement is uploaded.
                unset($validated[$field]);

                if ($request->hasFile($field)) {
                    $path = $request->file($field)->store($directory, 'public');

                    if ($path === false) {
                        throw ValidationException::withMessages([
                            $field => 'The image could not be saved.',
                        ]);
                    }

                    $newFiles[] = $path;
                    $validated[$field] = $path;

                    if ($student && $student->$field) {
                        $oldFiles[] = $student->$field;
                    }
                }
            }

            if ($student === null) {
                $created = Student::create($validated);
                if (!$created->exists) {
                    throw new RuntimeException('Record could not be created.');
                }
            } elseif (!$student->update($validated)) {
                throw new RuntimeException('Record could not be updated.');
            }
        } catch (Throwable $exception) {
            $this->deleteFiles($newFiles);
            throw $exception;
        }

        // Remove replaced images only after the database write succeeds.
        $this->deleteFiles($oldFiles);
    }

    private function deleteFiles(array $paths): void
    {
        foreach (array_unique($paths) as $path) {
            try {
                if (!Storage::disk('public')->delete($path)) {
                    report(new RuntimeException('Could not delete file: '.$path));
                }
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }
}
