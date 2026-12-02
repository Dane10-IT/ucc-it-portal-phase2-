@extends('layouts.app')

@section('content')

<div class="container">

    <h1 class="mb-4">Admissions</h1>

    <div class="card p-4">

        <h3>Admission Requirements</h3>

        <ul>
            <li>
                To be unconditionally admitted into UCC undergraduate
                programmes, applicants must possess a minimum of
                <strong><br>five (5) subjects at the GCE or CSEC level</strong><br>
                (including English Language and Mathematics) at grades
                A, B, C or 1, 2, 3 respectively.
            </li>

            <li>
                Candidates with <strong>four (4) CSEC subjects</strong>
                may apply pending completion of outstanding subjects or
                may complete UCC replacement <br>courses such as Core Mathematics,<br>
                English for Academic Purposes, and Fundamentals of Accounting.
            </li>

            <li>
                Applicants may also apply under the
                <strong>Mature Entry</strong> option.
                Candidates must be at least <strong>25 years old</strong>
                and <br>possess a minimum of
                <strong>five (5) years of work experience</strong>.
            </li>

            <li>
                Mature Entry applicants are required to submit academic
                qualifications, a résumé, a job letter, and three
                professional references.
            </li>
        </ul>

        <div class="mt-4">
            <a href="https://ucc.edu.jm/apply"
               target="_blank"
               class="btn btn-primary">
                Apply to UCC
            </a>
        </div>

    </div>

</div>

@endsection