<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            
                [
                 'category' => 'Opening Hours / Admission',
                 'question' => 'What are the library opening hours?',
                 'answer' => implode("\n", [
                 'Southern University College Library Opening Hours:',
                 '',
        '1. Main Library / Malaysian Chinese Literature Centre',
        'Monday to Friday: 8:30 AM - 9:00 PM',
        'Saturday: 8:30 AM - 12:00 PM',
        'Semester Break (Monday to Friday): 8:30 AM - 5:15 PM',
        'Semester Break (Saturday): Closed',
        '',
        '2. Audio Visual Room',
        'Monday to Friday: 8:30 AM - 4:30 PM',
        'Saturday: 8:30 AM - 11:45 AM',
        '',
        '3. Discussion Room / Research Room / Postgraduate Research Room',
        'Monday to Friday: 8:30 AM - 8:30 PM',
        'Saturday: 8:30 AM - 11:45 AM',
        '',
        '4. Traditional Chinese Medicine Library',
        'Monday to Friday: 8:30 AM - 5:15 PM',
        'Saturday: Closed',
        '',
        'All listed libraries and rooms are closed on Sundays and public holidays.',
        'The circulation counter closes 15 minutes before library closing time.',
        '',
        
    ]),
    'keywords' => 'opening hours, library hours, open, close, time, schedule, saturday, sunday, semester break, operating hours',
            ],

[
    'category' => 'Opening Hours / Admission',
    'question' => 'What time does the library close on Saturday?',
    'answer' => 'During the regular semester, the Main Library closes at 12:00 PM on Saturday. During semester break, it is closed on Saturdays.',
    'keywords' => 'saturday, saturday closing time, weekend hours, library saturday',
],
[
    'category' => 'Opening Hours / Admission',
    'question' => 'Is the library open during semester break?',
    'answer' => 'Yes. During semester break, the Main Library is open from Monday to Friday, 8:30 AM to 5:15 PM. It is closed on Saturdays, Sundays and public holidays.',
    'keywords' => 'semester break, semester break hours, holiday schedule, library semester break',
],
[
    'category' => 'Opening Hours / Admission',
    'question' => 'Is the library open on Sunday?',
    'answer' => 'No. The Main Library is closed on Sundays and public holidays.',
    'keywords' => 'sunday, sunday opening, weekend, closed sunday',
],


            [
                'category' => 'Opening Hours / Admission',
                'question' => 'Can non-members enter the library?',
                'answer' => 'Yes. Visitors who are not Southern University College members may enter the library and read certain collections.',
                'keywords' => 'visitor, non member, public, enter library',
            ],
            [
                'category' => 'Borrowing and Returning',
                'question' => 'How many books can I borrow?',
                'answer' => 'The number of books and borrowing duration depend on your library membership type. Please check the official Borrowing Privileges information.',
                'keywords' => 'borrow, borrowing limit, loan quota, books',
            ],
            [
                'category' => 'Borrowing and Returning',
                'question' => 'Can I borrow dictionaries?',
                'answer' => 'No. Dictionaries are reference materials that cannot be borrowed.',
                'keywords' => 'dictionary, dictionaries, borrow, reference',
            ],
            [
                'category' => 'Borrowing and Returning',
                'question' => 'What happens if I return books late?',
                'answer' => 'Overdue items may result in fines and suspension of borrowing privileges until the items are returned.',
                'keywords' => 'overdue, late return, fine, penalty',
            ],
            [
                'category' => 'Library Catalogue',
                'question' => 'How can I find a book in the library?',
                'answer' => 'Use the online Library Catalogue to check book availability, location, call number and borrowing status.',
                'keywords' => 'find book, search books, catalogue, location',
            ],
            [
                'category' => 'Library Catalogue',
                'question' => 'What search methods are available in the Library Catalogue?',
                'answer' => 'The Library Catalogue provides Basic Search, Advanced Search and Course Reserve search.',
                'keywords' => 'basic search, advanced search, course reserve, catalogue',
            ],
            [
                'category' => 'My Library Account',
                'question' => 'What is My Library Account?',
                'answer' => 'My Library Account allows users to check loans, renew or reserve books, view fines and search history, and recommend books.',
                'keywords' => 'library account, loans, reservation, fines',
            ],
            [
                'category' => 'My Library Account',
                'question' => 'How do I activate My Library Account?',
                'answer' => 'First-time users need to reset their password to activate their account. Refer to the official Library User Guide for instructions.',
                'keywords' => 'activate account, first login, reset password',
            ],
            [
                'category' => 'My Library Account',
                'question' => 'How many times can I renew a book online?',
                'answer' => 'You can renew an eligible library item online once. Renewal must be completed on or before the due date.',
                'keywords' => 'renew, renewal, renew books, how many times',
            ],
            [
                'category' => 'E-Resources / Databases',
                'question' => 'What are E-Resources?',
                'answer' => 'E-Resources include electronic books, journals, theses and dissertations that can be accessed online. Download availability depends on the resource.',
                'keywords' => 'e-resources, ebooks, journals, online materials',
            ],
            [
                'category' => 'E-Resources / Databases',
                'question' => 'What is a subscribed database?',
                'answer' => 'A subscribed database is an electronic database paid for by the university, with access restricted to authorized university members.',
                'keywords' => 'subscribed database, subscription, database access',
            ],
            [
                'category' => 'Printing & Photocopying',
                'question' => 'How much does library printing cost?',
                'answer' => 'The library lists RM0.10 for black-and-white copying or printing and RM1.00 for colour. A RM5.00 printing account is required for self-service use.',
                'keywords' => 'printing, photocopy, price, cost, colour, black white',
            ],
            [
                'category' => 'Turnitin',
                'question' => 'How can students start using Turnitin?',
                'answer' => 'Students need a Class ID and enrolment key from their lecturer. They can then register using their university email and follow the student guide.',
                'keywords' => 'turnitin, register, student, class id, enrolment key',
            ],
            [
                'category' => 'Other General FAQs',
                'question' => 'Where can I find past-year exam papers?',
                'answer' => 'Visit the official library website, open E-Resources and select Past Year Exam Papers.',
                'keywords' => 'past year papers, exam papers, examination, revision',
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }
    }
}