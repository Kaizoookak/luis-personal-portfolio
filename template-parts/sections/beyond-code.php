
<?php
/**
 * Beyond the Code Section
 *
 * @package LuisPortfolio
 */

$story_collections = [
    [
        'id' => 'capstone',
        'category' => 'BUILDING & DEFENDING IDEAS',
        'title' => 'A Milestone in the Capstone Journey',
        'description' => 'A capstone project is more than the final output. It is a journey of planning, problem-solving, collaboration, and learning how to communicate ideas. These moments represent the experience of presenting our work, explaining decisions, and listening to feedback.',
        'takeaway' => 'Every challenge is an opportunity to improve an idea and become more confident in presenting it.',
        'featured' => 'me capstone defended.jpg',
        'photos' => [
            [
                'image' => 'me capstone defended.jpg',
                'alt' => 'Luis during his capstone defense',
                'caption' => 'Presenting the capstone project',
            ],
            [
                'image' => 'capstonedefende with panelist.jpg',
                'alt' => 'Capstone defense with panelists',
                'caption' => 'Learning through questions and feedback',
            ],
        ],
        'size' => 'beyond-card-large',
    ],
    [
        'id' => 'hands-on-learning',
        'category' => 'LEARNING IN PRACTICE',
        'title' => 'Learning Through Hands-On Practice',
        'description' => 'Every laboratory session and classroom activity is an opportunity to turn lessons into practical experience. Working through tasks, solving problems, and completing assignments help build the patience and consistency needed to keep learning.',
        'takeaway' => 'Progress comes from practicing, making mistakes, and continuing to learn.',
        'featured' => 'comlab training.webp',
        'photos' => [
            [
                'image' => 'comlab training.webp',
                'alt' => 'Computer laboratory learning experience',
                'caption' => 'Learning in the computer laboratory',
            ],
            [
                'image' => 'normal class assignment.jpg',
                'alt' => 'Regular classroom assignment activity',
                'caption' => 'The work behind every output',
            ],
        ],
        'size' => 'beyond-card-tall',
    ],
    [
        'id' => 'creativity',
        'category' => 'CREATIVITY & EXPRESSION',
        'title' => 'Creativity Has a Place in Technology',
        'description' => 'Technology is not only about writing code. Creative activities have helped me appreciate visual communication, thoughtful design, and the value of expressing ideas through different forms of work.',
        'takeaway' => 'Creativity and technical thinking can work together to communicate ideas more effectively.',
        'featured' => 'arts.webp',
        'photos' => [
            [
                'image' => 'arts.webp',
                'alt' => 'Creative artwork and design activity',
                'caption' => 'Creative expression beyond the screen',
            ],
        ],
        'size' => 'beyond-card-standard',
    ],
    [
        'id' => 'rotc',
        'category' => 'DISCIPLINE, LEADERSHIP & SERVICE',
        'title' => 'Discipline, Leadership & Service',
        'description' => 'My experiences in the ROTC program became an important part of my growth outside the classroom. Through training, shared activities, and recognition, I learned to appreciate discipline, commitment, teamwork, and responsibility. These moments remind me that personal growth also happens through service and experiences with others.',
        'takeaway' => 'Discipline, teamwork, and responsibility are built through consistent effort and shared experiences.',
        'featured' => 'rotc awardess.webp',
        'photos' => [
            [
                'image' => 'rotc awardess.webp',
                'alt' => 'ROTC recognition and awarding experience',
                'caption' => 'A moment of recognition',
            ],
            [
                'image' => 'rotc firing.jpg',
                'alt' => 'ROTC training activity',
                'caption' => 'Learning focus through training',
            ],
            [
                'image' => 'rotc grad pic.webp',
                'alt' => 'ROTC graduation experience',
                'caption' => 'Growing through shared experiences',
            ],
            [
                'image' => 'rotc training.jpg',
                'alt' => 'ROTC training and formation',
                'caption' => 'Building discipline and responsibility',
            ],
        ],
        'size' => 'beyond-card-standard',
    ],
    [
        'id' => 'leadership',
        'category' => 'SCHOOL LEADERSHIP',
        'title' => 'Finding My Voice in Leadership',
        'description' => 'Taking part in school organization activities gave me opportunities to communicate, participate, and work with others. Speaking during an organization event was one of the experiences that helped me appreciate the responsibility that comes with representing a group.',
        'takeaway' => 'Leadership begins with the willingness to participate, communicate, and take responsibility.',
        'featured' => 'school organization fest speech for club president.jpg',
        'photos' => [
            [
                'image' => 'school organization fest speech for club president.jpg',
                'alt' => 'Speaking during a school organization event',
                'caption' => 'Speaking during a school organization event',
            ],
        ],
        'size' => 'beyond-card-standard',
    ],
];

$image_base = get_theme_file_uri('/assets/images/beyond-code/');

$story_data_json = wp_json_encode(
    $story_collections,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
);
?>

<section class="beyond-section section-padding" id="beyond-code">

    <script type="application/json" id="beyond-story-data"><?php echo $story_data_json; ?></script>

    <div class="container">

        <div class="beyond-header">
            <span class="section-label">05 / BEYOND THE CODE</span>

            <div class="beyond-heading">
                <div>
                    <h2>
                        More than just
                        <span class="text-gradient">technology.</span>
                    </h2>
                </div>

                <p>
                    The moments, experiences, and lessons that shaped me
                    beyond the screen.
                </p>
            </div>
        </div>

        <div class="beyond-grid">

            <?php foreach ($story_collections as $index => $story) : ?>
                <button
                    type="button"
                    class="beyond-card <?php echo esc_attr($story['size']); ?>"
                    data-story-index="<?php echo esc_attr((string) $index); ?>"
                    aria-label="<?php echo esc_attr('View story: ' . $story['title']); ?>"
                >
                    <span class="beyond-card-summary">

                        <img
                            src="<?php echo esc_url($image_base . rawurlencode($story['featured'])); ?>"
                            alt="<?php echo esc_attr($story['photos'][0]['alt']); ?>"
                            loading="lazy"
                            decoding="async"
                        >

                        <span class="beyond-image-overlay"></span>

                        <span class="beyond-card-content">

                            <span class="beyond-category">
                                <?php echo esc_html($story['category']); ?>
                            </span>

                            <span class="beyond-card-title">
                                <?php echo esc_html($story['title']); ?>
                            </span>

                            <span class="beyond-expand-label">
                                View story <span aria-hidden="true">+</span>
                            </span>

                        </span>
                    </span>
                </button>
            <?php endforeach; ?>

        </div>

        <!-- STORY MODAL -->

        <div class="beyond-story-modal" id="beyond-story-modal" hidden>

            <div class="beyond-modal-backdrop" data-story-close></div>

            <div
                class="beyond-modal-dialog"
                role="dialog"
                aria-modal="true"
                aria-labelledby="beyond-modal-title"
                aria-describedby="beyond-modal-description"
                tabindex="-1"
            >

                <button
                    type="button"
                    class="beyond-modal-close"
                    aria-label="Close story"
                    data-story-close
                >
                    &times;
                </button>

                <div class="beyond-modal-layout">

                    <!-- FEATURED IMAGE AND THUMBNAILS -->

                    <div class="beyond-modal-visual">

                        <div class="beyond-modal-featured">
                            <img
                                id="beyond-modal-image"
                                src=""
                                alt=""
                            >
                        </div>

                        <div
                            class="beyond-modal-thumbnails"
                            id="beyond-modal-thumbnails"
                            aria-label="Story photos"
                        ></div>

                    </div>

                    <!-- STORY DETAILS -->

                    <div class="beyond-modal-details">

                        <span
                            class="beyond-modal-category"
                            id="beyond-modal-category"
                        ></span>

                        <h3 id="beyond-modal-title"></h3>

                        <p
                            class="beyond-modal-description"
                            id="beyond-modal-description"
                        ></p>

                        <div class="beyond-modal-takeaway">

                            <span class="beyond-takeaway-label">
                                KEY TAKEAWAY
                            </span>

                            <p id="beyond-modal-takeaway"></p>

                        </div>

                        <!-- STORY NAVIGATION -->

                        <div class="beyond-modal-navigation">

                            <button
                                type="button"
                                class="beyond-modal-nav"
                                id="beyond-story-prev"
                            >
                                &larr; Previous Story
                            </button>

                            <span
                                class="beyond-story-counter"
                                id="beyond-story-counter"
                            ></span>

                            <button
                                type="button"
                                class="beyond-modal-nav"
                                id="beyond-story-next"
                            >
                                Next Story &rarr;
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- EXPLORE ALL MOMENTS -->

        <div class="beyond-more" id="beyond-more" hidden>
            <p class="beyond-more-heading">
                Every moment is part of the journey.
            </p>
        </div>

        <div class="beyond-explore">

            <button
                type="button"
                class="btn btn-secondary beyond-explore-button"
                id="beyond-explore-button"
                aria-expanded="false"
                aria-controls="beyond-more"
            >
                Explore All Moments
                <span aria-hidden="true">&#8595;</span>
            </button>

        </div>

    </div>

</section>

