<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EResource;

class EResourceSeeder extends Seeder
{
    public function run(): void
    {
        $resources = [
            [
                'name' => 'Academic Databases',
                'category' => 'Databases',
                'description' => 'Explore academic databases for research articles, journals, conference papers and scholarly information.',
                'url' => null,
                'access_type' => 'Library Access',

                'available_content' => "Academic databases provide access to scholarly journal articles, conference papers, research reports, literature reviews and other academic publications across different subjects. The available materials depend on the databases subscribed to by the library.",

                'how_to_access' => "1. Identify the academic database relevant to your subject.\n2. Check whether the database is available through the university library.\n3. Open the database platform.\n4. Sign in if institutional authentication is required.\n5. Start exploring the available academic materials.",

                'how_to_search' => "1. Enter keywords related to your research topic.\n2. Use quotation marks to search for an exact phrase when supported.\n3. Combine keywords using AND, OR or NOT if the database supports Boolean searching.\n4. Filter results by publication date, subject or document type.\n5. Open the relevant article to read its abstract or full text.",

                'access_requirements' => "Some academic databases require an active institutional account or a library subscription. Access to individual articles may depend on the university's subscription coverage.",
            ],
            [
                'name' => 'VitalSource E-Textbooks',
                'category' => 'E-Textbooks',
                'description' => 'Access digital textbooks and learning materials.',
                'url' => 'https://www.vitalsource.com/',
                'access_type' => 'Account Required',

                'available_content' => "VitalSource provides digital textbooks and educational materials. Depending on the textbook and access rights, students may use reading features such as searching within a book, highlighting text, adding notes and bookmarking pages.",

                'how_to_access' => "1. Open the VitalSource website.\n2. Sign in to your VitalSource account.\n3. Open your digital bookshelf.\n4. Select a textbook available in your account.\n5. Read the textbook using the supported reader.",

                'how_to_search' => "1. Search for a textbook using its title, author or ISBN.\n2. Review the search results.\n3. Select the relevant textbook.\n4. If the textbook is available in your bookshelf, open it.\n5. Use the textbook's built-in search feature to locate specific topics or keywords.",

                'access_requirements' => "A VitalSource account is required for account-based access. Reading a particular textbook requires a valid licence, purchase, redemption code or other authorized access. University-provided access is subject to institutional arrangements.",
            ],
            [
                'name' => 'Electronic Journals',
                'category' => 'E-Journals',
                'description' => 'Find scholarly journals and academic publications.',
                'url' => null,
                'access_type' => 'Library Access',

                'available_content' => "Electronic journals contain scholarly articles, research findings, literature reviews and academic discussions. Subjects may include information technology, business, education, science and the humanities, depending on the journals available to the library.",

                'how_to_access' => "1. Identify a journal or research topic.\n2. Find an appropriate journal platform or database.\n3. Open the journal's website.\n4. Sign in if the article requires institutional access.\n5. Select the journal issue or article you want to read.",

                'how_to_search' => "1. Enter the journal title, article title, author or research keywords.\n2. Narrow the results by subject or publication year.\n3. Read article abstracts to identify relevant research.\n4. Open the full text when access is available.\n5. Record the article's citation information for your assignment or research.",

                'access_requirements' => "Some journals are freely accessible, while others require a subscription or institutional authentication. Full-text availability depends on the journal publisher and the library's access rights.",
            ],
            [
                'name' => 'Electronic Newspapers',
                'category' => 'E-Newspapers',
                'description' => 'Explore digital newspapers and news articles for current affairs and research.',
                'url' => null,
                'access_type' => 'Library Access',

                'available_content' => "Electronic newspapers provide news reports, current affairs, business news, opinion articles and information about local and international events. Historical news archives may also be available through certain services.",

                'how_to_access' => "1. Identify the newspaper or news topic you want to explore.\n2. Open an available newspaper platform.\n3. Sign in if a subscription or account is required.\n4. Browse the latest articles or available archives.\n5. Select an article to read.",

                'how_to_search' => "1. Enter keywords related to an event, person or topic.\n2. Filter by date or news category if available.\n3. Compare reports from different sources.\n4. Check the publication date and author.\n5. Record the source information when using news articles in academic work.",

                'access_requirements' => "Access conditions vary by newspaper provider. Some articles are free, while premium articles and archives may require an account or subscription.",
            ],
            [
                'name' => 'Google Scholar',
                'category' => 'Reference Resources',
                'description' => 'Search scholarly literature across different academic disciplines.',
                'url' => 'https://scholar.google.com/',
                'access_type' => 'Open Access',

                'available_content' => "Google Scholar helps users discover scholarly articles, theses, books, conference papers and other academic literature. It provides citation information, related articles and links to available versions of publications.",

                'how_to_access' => "1. Open Google Scholar.\n2. Enter your research topic or keywords.\n3. Review the scholarly search results.\n4. Select a publication to view its available information.\n5. Open a full-text version when one is available.",

                'how_to_search' => "1. Enter specific keywords or an exact phrase.\n2. Use the year filters to find recent publications.\n3. Select 'Cited by' to discover newer research referencing an article.\n4. Select 'Related articles' to explore similar publications.\n5. Use the citation feature to obtain citation details and verify their accuracy before submitting your work.",

                'access_requirements' => "Google Scholar can be searched without a paid account. However, some publications found through Google Scholar are behind publisher paywalls and may require institutional access or payment.",
            ],
            [
                'name' => 'E-Resources Trials',
                'category' => 'E-Resources Trials',
                'description' => 'Learn about electronic resources that may be available for temporary trial access.',
                'url' => null,
                'access_type' => 'Library Access',

                'available_content' => "E-Resources Trials allow users to explore selected electronic databases, journals, e-books or research platforms during a temporary evaluation period. Available trial resources and dates may change.",

                'how_to_access' => "1. Check which trial resources are currently announced by the library.\n2. Review the trial period and access conditions.\n3. Open the trial platform using the provided access method.\n4. Sign in if authentication is required.\n5. Explore the available content before the trial period ends.",

                'how_to_search' => "1. Select a currently available trial resource.\n2. Enter relevant academic keywords.\n3. Use the platform's filters to narrow the results.\n4. Explore the articles, books or materials included in the trial.\n5. Evaluate whether the resource is useful for your academic work.",

                'access_requirements' => "Trial access is temporary and may be restricted to eligible university users. Availability, login requirements and expiry dates depend on the specific trial arrangement. No current trial is confirmed by this entry.",
            ],
            [
                'name' => 'Past Year Exam Papers',
                'category' => 'Past Year Papers',
                'description' => 'Find previous examination papers for revision and preparation.',
                'url' => null,
                'access_type' => 'Library Access',

                'available_content' => "Past year examination papers can help students understand question formats, common topics and examination structure. Available papers may vary by programme, course, academic year and permission to distribute them.",

                'how_to_access' => "1. Identify the course code or subject name.\n2. Check whether past examination papers for that course are available through the library.\n3. Use the authorized library access method if required.\n4. Locate the relevant academic year or examination session.\n5. Open the available examination paper for revision.",

                'how_to_search' => "1. Search using the course code or course title.\n2. Narrow the results by programme or subject if supported.\n3. Select the relevant examination year.\n4. Compare papers from different years when available.\n5. Use the questions to practise examination preparation.",

                'access_requirements' => "Availability depends on which examination papers the university has approved for access. Some materials may be restricted to current students or require institutional authentication.",
            ],
            [
                'name' => 'Turnitin',
                'category' => 'Turnitin System',
                'description' => 'Access plagiarism checking and academic integrity services.',
                'url' => 'https://www.turnitin.com/',
                'access_type' => 'Account Required',

                'available_content' => "Turnitin provides academic integrity and text similarity checking tools. Depending on the institution's enabled services, students may submit assignments, receive similarity reports and review instructor feedback.",

                'how_to_access' => "1. Confirm how Turnitin is provided for your course.\n2. Open the authorized Turnitin submission platform or learning management system.\n3. Sign in using the account or access method provided for your course.\n4. Open the relevant class or assignment.\n5. Follow the submission instructions shown by your instructor.",

                'how_to_search' => "Turnitin is primarily an assignment submission and similarity checking service rather than a scholarly literature search engine.\n\n1. Open the relevant assignment.\n2. Upload or submit your document when permitted.\n3. Review the submission confirmation.\n4. View the similarity report if it is available to students.\n5. Examine highlighted matches and revise your work appropriately.",

                'access_requirements' => "Turnitin access normally depends on an institution or instructor providing an authorized submission method. Similarity report visibility, submission limits and resubmission permissions depend on the course and institution settings.",
            ],
        ];

        foreach ($resources as $resource) {
            EResource::updateOrCreate(
                ['name' => $resource['name']],
                $resource
            );
        }
    }
}

