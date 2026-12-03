<?php
/**
 * Extra Theme Options: design, page text and labels
 *
 * One schema drives the extra Theme Options tabs and cards, their defaults and
 * their sanitising, so a field added here is editable, saved and readable with
 * langgam_fikir_get_option() / langgam_fikir_text() and nothing else.
 *
 * The original Homepage, Contact & Footer, Legal Entity and Social & SEO fields
 * stay hand-written in inc/admin/theme-options.php; this file adds to them.
 *
 * Storage is the existing single langgam_fikir_options array (see ssot.md 5.3).
 *
 * @package Langgam_Fikir
 * @since 2.11.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Bundled hero photographs (assets/images/hero/{slug}-960.jpg and -1920.jpg).
 * Photos are from Pexels; credits are in assets/images/hero/README.txt and README.md.
 *
 * @return array<string, string> slug => label
 */
function langgam_fikir_hero_photos() {
    return array(
        'library-corridor' => __( 'Library corridor', 'langgam-fikir' ),
        'reading-room'     => __( 'Reading room', 'langgam-fikir' ),
        'open-book'        => __( 'Open book', 'langgam-fikir' ),
        'leather-books'    => __( 'Leather-bound books', 'langgam-fikir' ),
    );
}

/**
 * Citation styles: key => short name (also the Theme Options choices; used by inc/citations.php).
 */
function langgam_fikir_cite_format_names() {
    return array(
        'apa'       => 'APA',
        'mla'       => 'MLA',
        'chicago'   => 'Chicago',
        'harvard'   => 'Harvard',
        'vancouver' => 'Vancouver',
        'ieee'      => 'IEEE',
        'ama'       => 'AMA',
        'asa'       => 'ASA',
        'turabian'  => 'Turabian',
        'wikipedia' => 'Wikipedia',
        'acs'       => 'ACS',
        'aip'       => 'AIP',
        'nlm'       => 'NLM',
        'aaa'       => 'AAA',
        'apsa'      => 'APSA',
        'oscola'    => 'OSCOLA',
        'nature'    => 'Nature',
        'acm'       => 'ACM',
        'bluebook'  => 'Bluebook',
        'iso690'    => 'ISO 690',
    );
}

/**
 * Download formats: key => label.
 */
function langgam_fikir_cite_export_names() {
    return array(
        'bibtex'      => 'BibTeX (.bib)',
        'ris'         => 'RIS (.ris)',
        'endnote'     => 'EndNote (.enw)',
        'csl-json'    => 'CSL-JSON (.json)',
        'cff'         => 'CFF (.cff)',
        'dublin-core' => 'Dublin Core (.xml)',
    );
}

/**
 * Light colour palettes. Dark mode is out of scope (ssot.md 9.2); every palette has a light page.
 * The values here drive the swatches and preview in Theme Options; the same palettes live in
 * assets/css/design.css as body.lf-scheme-* rules, so keep the two in sync.
 *
 * @return array<string, array{label:string, note:string, colors:array}>
 */
function langgam_fikir_color_schemes() {
    return array(
        'folio' => array(
            'label'  => __( 'Folio', 'langgam-fikir' ),
            'note'   => __( 'Cream, oxblood and sage with brass. Bookish and warm.', 'langgam-fikir' ),
            'colors' => array( '#5A1F2A', '#C79A3B', '#E8E6D8', '#F4EDE0' ),
        ),
        'earth' => array(
            'label'  => __( 'Earth', 'langgam-fikir' ),
            'note'   => __( 'Warm browns and gold. The original look.', 'langgam-fikir' ),
            'colors' => array( '#6B5B4A', '#C9A961', '#F5F5F0', '#FFFFFF' ),
        ),
        'slate' => array(
            'label'  => __( 'Slate', 'langgam-fikir' ),
            'note'   => __( 'Cool blue-grey, crisp and calm.', 'langgam-fikir' ),
            'colors' => array( '#2E3A46', '#4F7288', '#F3F5F7', '#FFFFFF' ),
        ),
        'sage'  => array(
            'label'  => __( 'Sage', 'langgam-fikir' ),
            'note'   => __( 'Muted green with soft brass.', 'langgam-fikir' ),
            'colors' => array( '#3F5247', '#8A9A5B', '#F2F4EE', '#FFFFFF' ),
        ),
        'clay'  => array(
            'label'  => __( 'Clay', 'langgam-fikir' ),
            'note'   => __( 'Terracotta and warm sand.', 'langgam-fikir' ),
            'colors' => array( '#6E3F33', '#C26B5A', '#F7F1EC', '#FFFFFF' ),
        ),
    );
}

/**
 * Every profile network the theme has an icon for (assets/icons/), in display order:
 * icon slug => array( name, option key, group ). Groups: social, work, audio, identity.
 * Facebook, Instagram, X and WhatsApp keep their original option keys (set on the hand-written
 * part of the Social & SEO tab). Lives here because Theme Options builds its fields from it.
 */
function langgam_fikir_social_catalog() {
    return array(
        'facebook'          => array( 'Facebook', 'social_facebook', 'social' ),
        'instagram'         => array( 'Instagram', 'social_instagram', 'social' ),
        'x'                 => array( 'X', 'social_twitter', 'social' ),
        'whatsapp'          => array( 'WhatsApp', 'social_whatsapp', 'social' ),
        'linkedin'          => array( 'LinkedIn', 'social_linkedin', 'social' ),
        'threads'           => array( 'Threads', 'social_threads', 'social' ),
        'tiktok'            => array( 'TikTok', 'social_tiktok', 'social' ),
        'youtube'           => array( 'YouTube', 'social_youtube', 'social' ),
        'telegram'          => array( 'Telegram', 'social_telegram', 'social' ),
        'bluesky'           => array( 'Bluesky', 'social_bluesky', 'social' ),
        'mastodon'          => array( 'Mastodon', 'social_mastodon', 'social' ),
        'pinterest'         => array( 'Pinterest', 'social_pinterest', 'social' ),
        'gtribe'            => array( 'GTribe', 'social_gtribe', 'social' ),
        'reddit'            => array( 'Reddit', 'social_reddit', 'social' ),
        'discord'           => array( 'Discord', 'social_discord', 'social' ),
        'tumblr'            => array( 'Tumblr', 'social_tumblr', 'social' ),
        'snapchat'          => array( 'Snapchat', 'social_snapchat', 'social' ),
        'line'              => array( 'LINE', 'social_line', 'social' ),
        'signal'            => array( 'Signal', 'social_signal', 'social' ),
        'wechat'            => array( 'WeChat', 'social_wechat', 'social' ),
        'quora'             => array( 'Quora', 'social_quora', 'social' ),
        'vimeo'             => array( 'Vimeo', 'social_vimeo', 'social' ),
        'twitch'            => array( 'Twitch', 'social_twitch', 'social' ),
        'flickr'            => array( 'Flickr', 'social_flickr', 'social' ),
        'goodreads'         => array( 'Goodreads', 'social_goodreads', 'work' ),
        'medium'            => array( 'Medium', 'social_medium', 'work' ),
        'substack'          => array( 'Substack', 'social_substack', 'work' ),
        'issuu'             => array( 'Issuu', 'social_issuu', 'work' ),
        'academia'          => array( 'Academia.edu', 'social_academia', 'work' ),
        'wordpress'         => array( 'WordPress', 'social_wordpress', 'work' ),
        'wordpress-profile' => array( 'WordPress.org', 'social_wordpress_profile', 'work' ),
        'github'            => array( 'GitHub', 'social_github', 'work' ),
        'behance'           => array( 'Behance', 'social_behance', 'work' ),
        'dribbble'          => array( 'Dribbble', 'social_dribbble', 'work' ),
        'fiverr'            => array( 'Fiverr', 'social_fiverr', 'work' ),
        'spotify'           => array( 'Spotify', 'social_spotify', 'audio' ),
        'soundcloud'        => array( 'SoundCloud', 'social_soundcloud', 'audio' ),
        'suno'              => array( 'Suno', 'social_suno', 'audio' ),
        'orcid'             => array( 'ORCID', 'social_orcid', 'identity' ),
        'isni'              => array( 'ISNI', 'social_isni', 'identity' ),
        'viaf'              => array( 'VIAF', 'social_viaf', 'identity' ),
        'oclc'              => array( 'OCLC WorldCat', 'social_oclc', 'identity' ),
        'wikidata'          => array( 'Wikidata', 'social_wikidata', 'identity' ),
        'wikipedia'         => array( 'Wikipedia', 'social_wikipedia', 'identity' ),
    );
}

/**
 * The extra Theme Options tabs and cards.
 *
 * Each tab: label, icon, optional 'existing' => true (adds cards to a hand-written tab),
 * and cards. Each card: title, desc, fields. Each field:
 *   type  text | textarea | email | url | number | select | checkbox | color | image | scheme
 *   label, desc, default, and where relevant: choices, min, max, rows, allow_empty.
 *
 * allow_empty fields may be saved blank on purpose (the element is then hidden);
 * for every other text field a blank value falls back to its default.
 *
 * @return array
 */
function langgam_fikir_extra_options_schema() {
    static $schema = null;
    if ( null !== $schema ) {
        return $schema;
    }

    $f = static function ( $type, $label, $default = '', $desc = '', $extra = array() ) {
        return array_merge( array( 'type' => $type, 'label' => $label, 'default' => $default, 'desc' => $desc ), $extra );
    };
    $para = __( 'Separate paragraphs with a blank line.', 'langgam-fikir' );

    // Profile cards, one per group, built from the icon catalogue. The first four social
    // networks are on the hand-written part of the tab.
    $groups = array(
        'social'   => array( __( 'More Social Profiles', 'langgam-fikir' ), __( 'Shown as icons beside the four above (in the footer and on the Contact page) and listed in Schema.org sameAs, which tells search engines these accounts are yours. Leave a field empty to hide that icon.', 'langgam-fikir' ) ),
        'work'     => array( __( 'Writing, Reading and Portfolio', 'langgam-fikir' ), __( 'Book, writing and portfolio profiles, shown and listed the same way.', 'langgam-fikir' ) ),
        'audio'    => array( __( 'Music and Audio', 'langgam-fikir' ), __( 'Podcasts, audiobooks and music, shown and listed the same way.', 'langgam-fikir' ) ),
        'identity' => array( __( 'Identity and Library Records', 'langgam-fikir' ), __( 'Authority records that identify the publisher or its authors in library catalogues and knowledge bases, for example https://orcid.org/0000-0002-1825-0097, https://isni.org/isni/0000000121032683, https://viaf.org/viaf/123456789, https://www.wikidata.org/wiki/Q42. They are the strongest sameAs links for search engines.', 'langgam-fikir' ) ),
    );
    $social_cards = array();
    foreach ( $groups as $group => $text ) {
        $fields = array();
        foreach ( langgam_fikir_social_catalog() as $slug => $network ) {
            if ( $group !== $network[2] || in_array( $slug, array( 'facebook', 'instagram', 'x', 'whatsapp' ), true ) ) {
                continue;
            }
            /* translators: %s: network name */
            $fields[ $network[1] ] = $f( 'url', sprintf( __( '%s URL', 'langgam-fikir' ), $network[0] ), '', '', array( 'allow_empty' => true ) );
        }
        if ( 'social' === $group ) {
            $fields['footer_social'] = $f( 'checkbox', __( 'Show the profile icons in the footer', 'langgam-fikir' ), 1 );
        }
        if ( 'identity' === $group ) {
            $fields['social_identity_icons'] = $f( 'checkbox', __( 'Show these as icons too', 'langgam-fikir' ), 1, __( 'Untick to list them in sameAs only, without icons.', 'langgam-fikir' ) );
        }
        $social_cards[] = array( 'title' => $text[0], 'desc' => $text[1], 'fields' => $fields );
    }

    $schema = array(

        /* ---------------------------------------------------------- Design */
        'design'   => array(
            'label' => __( 'Design', 'langgam-fikir' ),
            'icon'  => 'dashicons-art',
            'cards' => array(
                array(
                    'title'  => __( 'Colour Palette', 'langgam-fikir' ),
                    'desc'   => __( 'Pick a light palette, then optionally override individual colours. Dark mode is not offered.', 'langgam-fikir' ),
                    'fields' => array(
                        'color_scheme'     => $f( 'scheme', __( 'Palette', 'langgam-fikir' ), 'folio' ),
                        'color_primary'    => $f( 'color', __( 'Headings and hero', 'langgam-fikir' ), '', __( 'Optional. Empty uses the palette.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'color_accent'     => $f( 'color', __( 'Accent', 'langgam-fikir' ), '', __( 'Buttons, highlights and badges. Empty uses the palette.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'color_background' => $f( 'color', __( 'Page background', 'langgam-fikir' ), '', '', array( 'allow_empty' => true ) ),
                        'color_surface'    => $f( 'color', __( 'Alternate sections', 'langgam-fikir' ), '', __( 'Cards and tinted bands.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'color_text'       => $f( 'color', __( 'Body text', 'langgam-fikir' ), '', '', array( 'allow_empty' => true ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Typography', 'langgam-fikir' ),
                    'desc'   => __( 'Five typefaces share the work: Kagnue for titles, Crimson Text for headings, Sabon Next LT for reading text, Inter for the interface and Ferments for the tagline. Change any role here.', 'langgam-fikir' ),
                    'fields' => array(
                        'font_titles'  => $f( 'select', __( 'Site title and page titles', 'langgam-fikir' ), 'kagnue', '', array( 'choices' => array(
                            'kagnue'  => __( 'Kagnue', 'langgam-fikir' ),
                            'heading' => __( 'Same as headings', 'langgam-fikir' ),
                        ) ) ),
                        'font_heading' => $f( 'select', __( 'Headings and book titles', 'langgam-fikir' ), 'crimson', '', array( 'choices' => array(
                            'crimson' => __( 'Crimson Text', 'langgam-fikir' ),
                            'sabon'   => __( 'Sabon Next LT', 'langgam-fikir' ),
                            'georgia' => __( 'Georgia (system)', 'langgam-fikir' ),
                        ) ) ),
                        'font_reading' => $f( 'select', __( 'Reading text', 'langgam-fikir' ), 'sabon', __( 'Articles, About text, synopses and lead paragraphs.', 'langgam-fikir' ), array( 'choices' => array(
                            'sabon'   => __( 'Sabon Next LT', 'langgam-fikir' ),
                            'crimson' => __( 'Crimson Text', 'langgam-fikir' ),
                            'inter'   => __( 'Inter', 'langgam-fikir' ),
                        ) ) ),
                        'font_body'    => $f( 'select', __( 'Interface and body', 'langgam-fikir' ), 'inter', __( 'Navigation, buttons, forms and small text.', 'langgam-fikir' ), array( 'choices' => array(
                            'inter'  => __( 'Inter', 'langgam-fikir' ),
                            'sabon'  => __( 'Sabon Next LT', 'langgam-fikir' ),
                            'system' => __( 'System sans-serif', 'langgam-fikir' ),
                        ) ) ),
                        'font_tagline' => $f( 'select', __( 'Tagline and accents', 'langgam-fikir' ), 'ferments', '', array( 'choices' => array(
                            'ferments' => __( 'Ferments (script)', 'langgam-fikir' ),
                            'heading'  => __( 'Same as headings (italic)', 'langgam-fikir' ),
                        ) ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Text Justification', 'langgam-fikir' ),
                    'desc'   => __( 'Justify paragraphs and lists so both edges line up, as in a printed book. The last line of each paragraph stays aligned to the start.', 'langgam-fikir' ),
                    'fields' => array(
                        'justify_enabled'  => $f( 'checkbox', __( 'Justify text', 'langgam-fikir' ), 1 ),
                        'justify_scope'    => $f( 'select', __( 'Where', 'langgam-fikir' ), 'blog_only', '', array( 'choices' => array(
                            'blog_only'   => __( 'Articles only', 'langgam-fikir' ),
                            'entire_site' => __( 'Articles, pages, book synopses and the About text', 'langgam-fikir' ),
                        ) ) ),
                        'justify_hyphens'  => $f( 'checkbox', __( 'Hyphenate long words', 'langgam-fikir' ), 1, __( 'Avoids wide gaps between words in narrow columns. The browser uses the page language (English unless a book sets another).', 'langgam-fikir' ) ),
                        'justify_desktop'  => $f( 'checkbox', __( 'Wide screens only', 'langgam-fikir' ), 0, __( 'Keep text aligned to the start on screens narrower than 768px, where justified lines can leave gaps.', 'langgam-fikir' ) ),
                        'justify_fallback' => $f( 'checkbox', __( 'Also justify any article text', 'langgam-fikir' ), 0, __( 'Includes paragraphs inside any article element, for content added by plugins or page builders.', 'langgam-fikir' ) ),
                        'justify_exclude'  => $f( 'text', __( 'Leave these alone', 'langgam-fikir' ), '.elementor-testimonial', __( 'CSS selectors, separated by commas, for example .wp-block-quote, .no-justify', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Corners and Motion', 'langgam-fikir' ),
                    'desc'   => __( 'How rounded cards, images, buttons and fields are, and whether parts of the page drift while scrolling.', 'langgam-fikir' ),
                    'fields' => array(
                        'corner_style' => $f( 'select', __( 'Corners', 'langgam-fikir' ), 'soft', '', array( 'choices' => array(
                            'soft'  => __( 'Soft (default)', 'langgam-fikir' ),
                            'round' => __( 'Round (pill buttons, large radii)', 'langgam-fikir' ),
                            'sharp' => __( 'Sharp (the pre-2.11 look)', 'langgam-fikir' ),
                        ) ) ),
                        'parallax'     => $f( 'select', __( 'Parallax scrolling', 'langgam-fikir' ), 'desktop', __( 'Hero image, Showcase backdrop, the homepage About image, the About page logo and the book cover. Always off for visitors who prefer reduced motion.', 'langgam-fikir' ), array( 'choices' => array(
                            'desktop' => __( 'On for wide screens (default)', 'langgam-fikir' ),
                            'all'     => __( 'On for all screens', 'langgam-fikir' ),
                            'off'     => __( 'Off', 'langgam-fikir' ),
                        ) ) ),
                    ),
                ),
            ),
        ),

        /* ------------------------------------------------------ Login page */
        'login'    => array(
            'label' => __( 'Login Page', 'langgam-fikir' ),
            'icon'  => 'dashicons-lock',
            'cards' => array(
                array(
                    'title'  => __( 'Branded Login Screen', 'langgam-fikir' ),
                    'desc'   => __( 'The WordPress log in, lost password and reset password screens, styled with your palette, fonts, corners and logo (Appearance > Editor > Site Identity, or the Site Icon). Colours follow the Design tab.', 'langgam-fikir' ),
                    'fields' => array(
                        'login_custom' => $f( 'checkbox', __( 'Use the branded login screen', 'langgam-fikir' ), 1, __( 'Untick to go back to the standard WordPress screen.', 'langgam-fikir' ) ),
                        'login_layout' => $f( 'select', __( 'Layout', 'langgam-fikir' ), 'split', __( 'Split puts a photo panel with the site name and tagline beside the form. Photo puts the form on a card over a full-screen photo. Minimal is the form alone on the page colour.', 'langgam-fikir' ), array( 'choices' => array(
                            'split'   => __( 'Split (photo panel beside the form)', 'langgam-fikir' ),
                            'photo'   => __( 'Photo (form card over a full-screen photo)', 'langgam-fikir' ),
                            'minimal' => __( 'Minimal (form only)', 'langgam-fikir' ),
                        ) ) ),
                        'login_photo'  => $f( 'select', __( 'Photo', 'langgam-fikir' ), 'hero', __( 'Tinted with the heading colour. Not used by the Minimal layout.', 'langgam-fikir' ), array( 'choices' => array_merge(
                            array( 'hero' => __( 'Same as the homepage hero', 'langgam-fikir' ) ),
                            langgam_fikir_hero_photos(),
                            array(
                                'random' => __( 'A different bundled photo each visit', 'langgam-fikir' ),
                                'none'   => __( 'No photo (solid colour)', 'langgam-fikir' ),
                            )
                        ) ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Login Text', 'langgam-fikir' ),
                    'desc'   => __( 'The welcome above the form and the line under the site name and tagline on the photo panel. The other screens (lost password, new password) have their own fixed headings.', 'langgam-fikir' ),
                    'fields' => array(
                        'login_heading' => $f( 'text', __( 'Heading', 'langgam-fikir' ), __( 'Welcome back', 'langgam-fikir' ), __( 'Empty hides it.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'login_text'    => $f( 'text', __( 'Line under the heading', 'langgam-fikir' ), __( 'Sign in to manage books, articles and the catalogue.', 'langgam-fikir' ), __( 'Empty hides it.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'login_caption' => $f( 'textarea', __( 'Photo panel caption', 'langgam-fikir' ), __( 'Books, articles and ideas, from manuscript to bookshelf.', 'langgam-fikir' ), __( 'Shown on the Split and Photo layouts. Empty hides it.', 'langgam-fikir' ), array( 'rows' => 2, 'allow_empty' => true ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Login Address', 'langgam-fikir' ),
                    'desc'   => __( 'Move the log in screen to an address only you know, so password-guessing bots cannot find it. Visitors who are not logged in and open wp-login.php or wp-admin are sent to the redirect address instead. Bookmark the new address before you log out. Locked out? Rename the theme\'s folder by FTP or in your host\'s file manager to bring back wp-login.php.', 'langgam-fikir' ),
                    'fields' => array(
                        'login_hide'     => $f( 'checkbox', __( 'Use a private login address', 'langgam-fikir' ), 0, __( 'If comments require logging in, the comment form\'s "log in" link shows this address.', 'langgam-fikir' ) ),
                        'login_slug'     => $f( 'slug', __( 'Login address', 'langgam-fikir' ), 'login', __( 'Lower-case letters, numbers and dashes. Names WordPress already uses (such as wp-admin) are not accepted.', 'langgam-fikir' ) ),
                        'login_redirect' => $f( 'slug', __( 'Redirect address', 'langgam-fikir' ), '404', __( 'Where wp-login.php and wp-admin send visitors who are not logged in. The default, 404, shows the Page Not Found page.', 'langgam-fikir' ) ),
                    ),
                ),
            ),
        ),

        /* --------------------------------------------------- Print and PDF */
        'print'    => array(
            'label' => __( 'Print & PDF', 'langgam-fikir' ),
            'icon'  => 'dashicons-printer',
            'cards' => array(
                array(
                    'title'  => __( 'Print and PDF Buttons', 'langgam-fikir' ),
                    'desc'   => __( 'A Print button beside the share buttons. Readers print, or choose Save as PDF in the print dialog. With Chrome on the server (below), a Download PDF button gives them a ready-made file instead.', 'langgam-fikir' ),
                    'fields' => array(
                        'print_on_posts' => $f( 'checkbox', __( 'On articles', 'langgam-fikir' ), 1 ),
                        'print_on_books' => $f( 'checkbox', __( 'On book pages', 'langgam-fikir' ), 1 ),
                        'print_on_pages' => $f( 'checkbox', __( 'On pages', 'langgam-fikir' ), 0, __( 'Printing always works from the browser menu; these only add the buttons.', 'langgam-fikir' ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Printed Page', 'langgam-fikir' ),
                    'desc'   => __( 'How every page looks on paper and in a PDF: the menu, footer, buttons and forms are left out, the text is set in the body font in black on white, and headings, images and tables are kept off page breaks.', 'langgam-fikir' ),
                    'fields' => array(
                        'print_paper'   => $f( 'select', __( 'Paper size', 'langgam-fikir' ), 'A4', '', array( 'choices' => array(
                            'A4'     => __( 'A4 (210 × 297 mm)', 'langgam-fikir' ),
                            'A5'     => __( 'A5 (148 × 210 mm, book size)', 'langgam-fikir' ),
                            'letter' => __( 'US Letter (8.5 × 11 in)', 'langgam-fikir' ),
                        ) ) ),
                        'print_margins' => $f( 'select', __( 'Margins', 'langgam-fikir' ), 'normal', '', array( 'choices' => array(
                            'narrow' => __( 'Narrow (12 mm)', 'langgam-fikir' ),
                            'normal' => __( 'Normal (18 mm)', 'langgam-fikir' ),
                            'wide'   => __( 'Wide (25 mm)', 'langgam-fikir' ),
                        ) ) ),
                        'print_size'    => $f( 'select', __( 'Text size', 'langgam-fikir' ), '11', '', array( 'choices' => array(
                            '10' => __( 'Small (10 pt)', 'langgam-fikir' ),
                            '11' => __( 'Normal (11 pt)', 'langgam-fikir' ),
                            '12' => __( 'Large (12 pt)', 'langgam-fikir' ),
                            '13' => __( 'Extra large (13 pt)', 'langgam-fikir' ),
                        ) ) ),
                        'print_header'   => $f( 'checkbox', __( 'Site name and logo at the top', 'langgam-fikir' ), 1 ),
                        'print_footer'   => $f( 'checkbox', __( 'Web address and print date at the end', 'langgam-fikir' ), 1 ),
                        'print_citation' => $f( 'checkbox', __( 'A ready-made citation at the end', 'langgam-fikir' ), 1, __( 'In the first style ticked under Citations. Pages that already show a citation box print that instead.', 'langgam-fikir' ) ),
                        'print_links'    => $f( 'checkbox', __( 'Print the web address after each link', 'langgam-fikir' ), 1, __( 'Only links to other websites, so a reader of the paper copy can still follow them.', 'langgam-fikir' ) ),
                        'print_images'   => $f( 'checkbox', __( 'Print images', 'langgam-fikir' ), 1, __( 'Untick to save ink: book covers are still printed.', 'langgam-fikir' ) ),
                    ),
                ),
                array(
                    'title'  => __( 'PDF Files on the Server', 'langgam-fikir' ),
                    'desc'   => __( 'Google Chrome or Chromium installed on the web server can turn a page into a PDF file, using the printed-page settings above. Each file is made once and kept until the page or these settings change. Most shared hosting has no Chrome: the status below says whether this server can do it. Without it the button opens the print dialog, where readers can save a PDF themselves.', 'langgam-fikir' ),
                    'fields' => array(
                        'pdf_engine'     => $f( 'select', __( 'Make PDFs with', 'langgam-fikir' ), 'browser', '', array( 'choices' => array(
                            'browser' => __( "The reader's browser (Save as PDF in the print dialog)", 'langgam-fikir' ),
                            'chrome'  => __( 'Chrome on this server (a Download PDF button)', 'langgam-fikir' ),
                        ) ) ),
                        'pdf_chrome_path' => $f( 'text', __( 'Chrome program', 'langgam-fikir' ), '', __( 'Full path, for example /usr/bin/google-chrome. Leave empty to look in the usual places.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'pdf_no_sandbox'  => $f( 'checkbox', __( 'Run Chrome without its sandbox', 'langgam-fikir' ), 0, __( 'Only if the status says Chrome fails to start: some servers and containers need it.', 'langgam-fikir' ) ),
                        'pdf_status'      => $f( 'status', __( 'Status', 'langgam-fikir' ), '', '', array( 'callback' => 'langgam_fikir_pdf_status_html' ) ),
                    ),
                ),
            ),
        ),

        /* ------------------------------------------------------- Citations */
        'citations' => array(
            'label' => __( 'Citations', 'langgam-fikir' ),
            'icon'  => 'dashicons-format-quote',
            'cards' => array(
                array(
                    'title'  => __( 'Citation Box', 'langgam-fikir' ),
                    'desc'   => __( 'A "Cite this" box readers use to copy a reference in their style or download it for Zotero, Mendeley or EndNote. Books are cited as books (author, year, title, publisher, ISBN). You can also place a box anywhere with the Citation block or the [cite] shortcode.', 'langgam-fikir' ),
                    'fields' => array(
                        'cite_auto'      => $f( 'checkbox', __( 'Add the citation box automatically', 'langgam-fikir' ), 0 ),
                        'cite_on_posts'  => $f( 'checkbox', __( 'On articles', 'langgam-fikir' ), 1 ),
                        'cite_on_books'  => $f( 'checkbox', __( 'On book pages', 'langgam-fikir' ), 1 ),
                        'cite_on_pages'  => $f( 'checkbox', __( 'On pages', 'langgam-fikir' ), 0 ),
                        'cite_position'  => $f( 'select', __( 'Position on articles and pages', 'langgam-fikir' ), 'bottom', __( 'On book pages the box sits under the synopsis.', 'langgam-fikir' ), array( 'choices' => array(
                            'bottom' => __( 'After the text', 'langgam-fikir' ),
                            'top'    => __( 'Before the text', 'langgam-fikir' ),
                        ) ) ),
                        'cite_exclude'   => $f( 'text', __( 'Never on these posts', 'langgam-fikir' ), '', __( 'Post IDs separated by commas.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Styles and Exports', 'langgam-fikir' ),
                    'desc'   => __( 'The citation styles readers can pick from (the first ticked is shown first) and the files they can download.', 'langgam-fikir' ),
                    'fields' => array(
                        'cite_formats' => $f( 'checklist', __( 'Citation styles', 'langgam-fikir' ), implode( ',', array_keys( langgam_fikir_cite_format_names() ) ), '', array( 'choices' => langgam_fikir_cite_format_names(), 'min_one' => 'apa' ) ),
                        'cite_exports' => $f( 'checklist', __( 'Download formats', 'langgam-fikir' ), 'bibtex,ris,endnote,csl-json,cff,dublin-core', __( 'Untick them all to hide the download menu.', 'langgam-fikir' ), array( 'choices' => langgam_fikir_cite_export_names() ) ),
                        'cite_picker'  => $f( 'select', __( 'Style picker', 'langgam-fikir' ), 'dropdown', '', array( 'choices' => array(
                            'dropdown' => __( 'Drop-down menu', 'langgam-fikir' ),
                            'tabs'     => __( 'Tabs', 'langgam-fikir' ),
                            'buttons'  => __( 'Buttons', 'langgam-fikir' ),
                        ) ) ),
                        'cite_box'     => $f( 'select', __( 'Box style', 'langgam-fikir' ), 'classic', __( 'Colours, fonts and corners follow the Design tab.', 'langgam-fikir' ), array( 'choices' => array(
                            'classic'  => __( 'Classic (accent bar, tinted header)', 'langgam-fikir' ),
                            'academic' => __( 'Academic (ruled, bookish)', 'langgam-fikir' ),
                            'minimal'  => __( 'Minimal (no frame)', 'langgam-fikir' ),
                        ) ) ),
                        'cite_toggle'  => $f( 'checkbox', __( 'Show the collapse button', 'langgam-fikir' ), 1 ),
                        'cite_et_al'   => $f( 'number', __( 'Use "et al." after this many authors', 'langgam-fikir' ), 3, '', array( 'min' => 1, 'max' => 999 ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Scholarly Metadata', 'langgam-fikir' ),
                    'desc'   => __( 'Helps Google Scholar and reference managers recognise articles and books.', 'langgam-fikir' ),
                    'fields' => array(
                        'cite_scholar' => $f( 'checkbox', __( 'Google Scholar tags (citation_title, citation_author and so on)', 'langgam-fikir' ), 1 ),
                        'cite_schema'  => $f( 'checkbox', __( 'Mark articles as ScholarlyArticle in Schema.org', 'langgam-fikir' ), 1, __( 'Added to the theme\'s existing article data, not as a second copy.', 'langgam-fikir' ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Citation Analytics', 'langgam-fikir' ),
                    'desc'   => __( 'Counts how often citations are shown, copied and downloaded. Stored on this site only; see Appearance > Citation Analytics.', 'langgam-fikir' ),
                    'fields' => array(
                        'cite_analytics' => $f( 'checkbox', __( 'Count citation views, copies and downloads', 'langgam-fikir' ), 0 ),
                        'cite_consent'   => $f( 'checkbox', __( 'Only count visitors who accepted statistics cookies', 'langgam-fikir' ), 1, __( 'Reads the consent cookie of CookieYes, Complianz, Cookiebot, GDPR Cookie Compliance or Borlabs. Without a consent plugin, counting is allowed.', 'langgam-fikir' ) ),
                        'cite_cooldown'  => $f( 'select', __( 'Count repeat actions', 'langgam-fikir' ), 'session', '', array( 'choices' => array(
                            'session' => __( 'Once a minute per visitor (no personal data stored)', 'langgam-fikir' ),
                            'ip_hash' => __( 'Once a minute per IP address (a one-way hash, kept briefly)', 'langgam-fikir' ),
                            'none'    => __( 'Every time', 'langgam-fikir' ),
                        ) ) ),
                        'cite_retention' => $f( 'select', __( 'Keep records for', 'langgam-fikir' ), '90', '', array( 'choices' => array(
                            '30'  => __( '30 days', 'langgam-fikir' ),
                            '90'  => __( '90 days', 'langgam-fikir' ),
                            '180' => __( '180 days', 'langgam-fikir' ),
                            '365' => __( 'One year', 'langgam-fikir' ),
                            '0'   => __( 'Forever', 'langgam-fikir' ),
                        ) ) ),
                    ),
                ),
            ),
        ),

        /* ---------------------------------------------------- Homepage (adds) */
        'homepage' => array(
            'existing' => true,
            'cards'    => array(
                array(
                    'title'  => __( 'Hero Photo and Buttons', 'langgam-fikir' ),
                    'desc'   => __( 'A photograph behind the hero statement, tinted with your colours, with a parallax effect. A picture chosen under Hero Background Image above overrides it. Photos are from Pexels.', 'langgam-fikir' ),
                    'fields' => array(
                        'hero_layout'          => $f( 'select', __( 'Hero layout', 'langgam-fikir' ), 'split', __( 'Split puts the heading and text beside the picture. Banner puts the statement over a full-width photo. Card puts a white card with the heading and buttons over the photo.', 'langgam-fikir' ), array( 'choices' => array(
                            'split'  => __( 'Split (text beside a photo)', 'langgam-fikir' ),
                            'banner' => __( 'Banner (text over a full-width photo)', 'langgam-fikir' ),
                            'card'   => __( 'Card (white card over a full-width photo)', 'langgam-fikir' ),
                        ) ) ),
                        'hero_visual'          => $f( 'select', __( 'Hero picture (Split layout)', 'langgam-fikir' ), 'covers', __( 'Covers scatters your latest book covers; it falls back to the photo until at least three books have a cover image.', 'langgam-fikir' ), array( 'choices' => array(
                            'covers' => __( 'Floating book covers', 'langgam-fikir' ),
                            'photo'  => __( 'Photo', 'langgam-fikir' ),
                        ) ) ),
                        'ghost_wordmark'       => $f( 'checkbox', __( 'Large faint site name behind the hero and in the footer', 'langgam-fikir' ), 1 ),
                        'hero_eyebrow'         => $f( 'text', __( 'Hero eyebrow (Split and Card layouts)', 'langgam-fikir' ), __( 'Independent publisher · Since 2025', 'langgam-fikir' ), __( 'A small line above the heading. Empty hides it.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'hero_heading'         => $f( 'text', __( 'Hero heading (Split layout)', 'langgam-fikir' ), __( 'Books that cross borders.', 'langgam-fikir' ), __( 'The large heading. The Hero Text above becomes the paragraph under it.', 'langgam-fikir' ) ),
                        'hero_photo'           => $f( 'select', __( 'Hero photo', 'langgam-fikir' ), 'library-corridor', '', array( 'choices' => array_merge(
                            langgam_fikir_hero_photos(),
                            array(
                                'random' => __( 'Random (a different photo each visit)', 'langgam-fikir' ),
                                'none'   => __( 'No photo (solid colour)', 'langgam-fikir' ),
                            )
                        ) ) ),
                        'hero_primary_label'   => $f( 'text', __( 'First button', 'langgam-fikir' ), __( 'View Books', 'langgam-fikir' ), __( 'Links to the publications archive.', 'langgam-fikir' ) ),
                        'hero_secondary_label' => $f( 'text', __( 'Second button', 'langgam-fikir' ), __( 'Learn More', 'langgam-fikir' ), __( 'Links to the About page.', 'langgam-fikir' ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Announcement Bar', 'langgam-fikir' ),
                    'desc'   => __( 'A slim notice above the hero, for an event, launch or sale. Off by default; hidden when the text is empty.', 'langgam-fikir' ),
                    'fields' => array(
                        'announce_enabled' => $f( 'checkbox', __( 'Show the announcement bar', 'langgam-fikir' ), 0 ),
                        'announce_text'    => $f( 'text', __( 'Announcement text', 'langgam-fikir' ), __( 'Special event: join us for our next book launch.', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'announce_label'   => $f( 'text', __( 'Link text', 'langgam-fikir' ), __( 'Learn More', 'langgam-fikir' ), __( 'Empty hides the link.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'announce_url'     => $f( 'url', __( 'Link address', 'langgam-fikir' ), '', '', array( 'allow_empty' => true ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Header Button', 'langgam-fikir' ),
                    'desc'   => __( 'An optional button at the right of the menu, for example "Submit a manuscript". Hidden when the text or the address is empty.', 'langgam-fikir' ),
                    'fields' => array(
                        'header_cta_label' => $f( 'text', __( 'Button text', 'langgam-fikir' ), '', '', array( 'allow_empty' => true ) ),
                        'header_cta_url'   => $f( 'url', __( 'Button address', 'langgam-fikir' ), '', '', array( 'allow_empty' => true ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Call-to-action Band', 'langgam-fikir' ),
                    'desc'   => __( 'A full-width band in the heading colour with a short pitch, up to three points and a button. Off by default.', 'langgam-fikir' ),
                    'fields' => array(
                        'cta_enabled'      => $f( 'checkbox', __( 'Show the band', 'langgam-fikir' ), 0 ),
                        'cta_eyebrow'      => $f( 'text', __( 'Eyebrow', 'langgam-fikir' ), __( 'Work with us', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'cta_heading'      => $f( 'text', __( 'Heading', 'langgam-fikir' ), __( 'Have a manuscript that deserves a readership?', 'langgam-fikir' ) ),
                        'cta_text'         => $f( 'textarea', __( 'Text', 'langgam-fikir' ), __( 'We publish few books so that we can give each one our full attention.', 'langgam-fikir' ) ),
                        'cta_point_1'      => $f( 'text', __( 'Point 1', 'langgam-fikir' ), __( 'Careful editorial partnership', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'cta_point_2'      => $f( 'text', __( 'Point 2', 'langgam-fikir' ), __( 'Thoughtful, unhurried design', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'cta_point_3'      => $f( 'text', __( 'Point 3', 'langgam-fikir' ), __( 'Honest advocacy for every author', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'cta_button_label' => $f( 'text', __( 'Button text', 'langgam-fikir' ), __( 'Get in touch', 'langgam-fikir' ) ),
                        'cta_button_url'   => $f( 'url', __( 'Button address', 'langgam-fikir' ), '', __( 'Empty links to the Contact page.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Highlights Strip', 'langgam-fikir' ),
                    'desc'   => __( 'Three short facts in a band under the hero. Empty ones are hidden.', 'langgam-fikir' ),
                    'fields' => array(
                        'highlights_enabled' => $f( 'checkbox', __( 'Show the highlights strip', 'langgam-fikir' ), 1 ),
                        'highlight_1'        => $f( 'text', __( 'Highlight 1', 'langgam-fikir' ), __( 'Independent Malaysian publisher', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'highlight_2'        => $f( 'text', __( 'Highlight 2', 'langgam-fikir' ), __( 'Translations and original works', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'highlight_3'        => $f( 'text', __( 'Highlight 3', 'langgam-fikir' ), __( 'Publishing since 2025', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                    ),
                ),
                array(
                    'title'  => __( 'About Section Text', 'langgam-fikir' ),
                    'desc'   => __( 'The text beside the About image on the homepage. The image comes from the About page\'s featured image.', 'langgam-fikir' ),
                    'fields' => array(
                        'about_snippet_heading' => $f( 'text', __( 'Heading', 'langgam-fikir' ), __( 'Preserving the Art of Thoughtful Publishing', 'langgam-fikir' ) ),
                        'about_snippet_text'    => $f( 'textarea', __( 'Text', 'langgam-fikir' ), __( "At Langgam Fikir, we believe that books are more than just paper and ink—they are vessels of culture, history, and human experience. Founded with a mission to elevate local voices and translate global wisdom.\n\nOur catalog spans history, philosophy, literature, and social sciences, carefully curated to challenge perspectives and enrich the mind.", 'langgam-fikir' ), $para, array( 'rows' => 6 ) ),
                        'about_snippet_button'  => $f( 'text', __( 'Button', 'langgam-fikir' ), __( 'Read Our Full Story', 'langgam-fikir' ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Section Headings', 'langgam-fikir' ),
                    'desc'   => __( 'Headings and subtitles of the Latest Publications and Resources sections.', 'langgam-fikir' ),
                    'fields' => array(
                        'books_heading'      => $f( 'text', __( 'Publications heading', 'langgam-fikir' ), __( 'Latest Publications', 'langgam-fikir' ) ),
                        'books_subtitle'     => $f( 'textarea', __( 'Publications subtitle', 'langgam-fikir' ), __( 'Our newest releases, representing the finest in contemporary thought and literature.', 'langgam-fikir' ) ),
                        'resources_heading'  => $f( 'text', __( 'Resources heading', 'langgam-fikir' ), __( 'Resources & Insights', 'langgam-fikir' ) ),
                        'resources_subtitle' => $f( 'textarea', __( 'Resources subtitle', 'langgam-fikir' ), __( 'Articles, interviews, and updates from the world of Langgam Fikir.', 'langgam-fikir' ) ),
                        'books_layout'       => $f( 'select', __( 'Publications layout', 'langgam-fikir' ), 'carousel', __( 'Carousel is a swipeable row with previous and next buttons; Grid wraps the books into rows.', 'langgam-fikir' ), array( 'choices' => array(
                            'carousel' => __( 'Carousel (swipeable row)', 'langgam-fikir' ),
                            'grid'     => __( 'Grid', 'langgam-fikir' ),
                        ) ) ),
                        'view_more_label'    => $f( 'text', __( '"View more" button', 'langgam-fikir' ), __( 'VIEW MORE', 'langgam-fikir' ) ),
                    ),
                ),
            ),
        ),

        /* ------------------------------------------------------ Pages tab */
        'pages'    => array(
            'label' => __( 'About & Contact Pages', 'langgam-fikir' ),
            'icon'  => 'dashicons-admin-page',
            'cards' => array(
                array(
                    'title'  => __( 'About Page', 'langgam-fikir' ),
                    'desc'   => __( 'Text on the About page layout. Anything typed in the About page editor replaces the "Mission text" below.', 'langgam-fikir' ),
                    'fields' => array(
                        'about_lead'            => $f( 'textarea', __( 'Lead paragraph', 'langgam-fikir' ), __( 'Langgam Fikir is an independent publishing house dedicated to bringing profound narratives and critical thought to the forefront of the Malaysian literary scene.', 'langgam-fikir' ), __( 'The larger introduction under the page title.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'about_mission_heading' => $f( 'text', __( 'Section heading', 'langgam-fikir' ), __( 'Our Mission', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'about_mission_text'    => $f( 'textarea', __( 'Mission text', 'langgam-fikir' ), __( "Founded in 2025, we operate with a singular vision: to publish books that matter. In an age of fleeting digital content, we believe in the enduring power of the physical book as a technology for preserving deep thought.\n\nWe focus on translating key works of global philosophy and literature into Malay, while also nurturing local voices that speak with clarity and courage on contemporary issues.", 'langgam-fikir' ), $para, array( 'rows' => 6 ) ),
                        'about_card1_title'     => $f( 'text', __( 'Card 1 title', 'langgam-fikir' ), __( 'Translation', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'about_card1_text'      => $f( 'textarea', __( 'Card 1 text', 'langgam-fikir' ), __( 'Bridging cultures by bringing world classics to local readers with high-fidelity translations.', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'about_card2_title'     => $f( 'text', __( 'Card 2 title', 'langgam-fikir' ), __( 'Original Works', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'about_card2_text'      => $f( 'textarea', __( 'Card 2 text', 'langgam-fikir' ), __( 'Providing a platform for Malaysian thinkers, poets, and storytellers to document our times.', 'langgam-fikir' ), __( 'Empty cards are hidden.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'about_contact_heading' => $f( 'text', __( 'Contact prompt', 'langgam-fikir' ), __( 'Have any questions?', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'about_contact_label'   => $f( 'text', __( 'Contact link text', 'langgam-fikir' ), __( 'Contact us!', 'langgam-fikir' ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Contact Page', 'langgam-fikir' ),
                    'desc'   => __( 'Text on the Contact page and in its form. The email, phone and address shown beside the form come from Contact & Footer.', 'langgam-fikir' ),
                    'fields' => array(
                        'contact_description'   => $f( 'textarea', __( 'Introduction', 'langgam-fikir' ), __( 'We would love to hear from you. Send us a message and we will reply as soon as we can.', 'langgam-fikir' ), __( 'Shown beside the form. Leave empty to hide it.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'contact_follow_label'  => $f( 'text', __( 'Social links label', 'langgam-fikir' ), __( 'Find us on:', 'langgam-fikir' ) ),
                        'contact_ph_name'       => $f( 'text', __( 'Name placeholder', 'langgam-fikir' ), __( 'Name', 'langgam-fikir' ) ),
                        'contact_ph_email'      => $f( 'text', __( 'Email placeholder', 'langgam-fikir' ), __( 'Email', 'langgam-fikir' ) ),
                        'contact_ph_subject'    => $f( 'text', __( 'Subject placeholder', 'langgam-fikir' ), __( 'Subject', 'langgam-fikir' ) ),
                        'contact_ph_message'    => $f( 'text', __( 'Message placeholder', 'langgam-fikir' ), __( 'Type your message', 'langgam-fikir' ) ),
                        'contact_submit_label'  => $f( 'text', __( 'Submit button', 'langgam-fikir' ), __( 'Send message', 'langgam-fikir' ) ),
                        'contact_msg_success'   => $f( 'textarea', __( 'Success message', 'langgam-fikir' ), __( 'Thank you for your message! We will get back to you soon.', 'langgam-fikir' ) ),
                        'contact_msg_error'     => $f( 'textarea', __( 'Error message', 'langgam-fikir' ), __( 'There was an error sending your message. Please try again.', 'langgam-fikir' ) ),
                        'contact_order_subject' => $f( 'text', __( 'Order email subject', 'langgam-fikir' ), __( 'Book Order - {title}', 'langgam-fikir' ), __( 'Pre-filled when a visitor clicks Order on a book. Use {title}.', 'langgam-fikir' ) ),
                        'contact_order_message' => $f( 'textarea', __( 'Order email message', 'langgam-fikir' ), __( "I am interested in ordering:\n\nBook: {title}\nAuthor: {author}\nYear: {year}\nPrice: RM {price}\n\nQuantity: \n\nPlease provide me with ordering details.\n\nThank you.", 'langgam-fikir' ), __( 'Use {title}, {author}, {year} and {price}. A line whose author, year or price is empty is left out.', 'langgam-fikir' ), array( 'rows' => 8 ) ),
                    ),
                ),
            ),
        ),

        /* ------------------------------------------- Contact & Footer (adds) */
        'contact'  => array(
            'existing' => true,
            'cards'    => array(
                array(
                    'title'  => __( 'Footer Wording', 'langgam-fikir' ),
                    'desc'   => __( 'Headings and the copyright suffix in the footer.', 'langgam-fikir' ),
                    'fields' => array(
                        'footer_legal_heading'   => $f( 'text', __( 'Legal column heading', 'langgam-fikir' ), __( 'Legal', 'langgam-fikir' ) ),
                        'footer_contact_heading' => $f( 'text', __( 'Contact column heading', 'langgam-fikir' ), __( 'Contact', 'langgam-fikir' ) ),
                        'footer_rights'          => $f( 'text', __( 'Copyright suffix', 'langgam-fikir' ), __( 'All rights reserved.', 'langgam-fikir' ), __( 'Shown after "© year site name."', 'langgam-fikir' ) ),
                    ),
                ),
            ),
        ),

        /* -------------------------------------------- Social & SEO (adds) */
        'social'   => array(
            'existing' => true,
            'cards'    => array(
                array(
                    'title'  => __( 'Search Engines', 'langgam-fikir' ),
                    'desc'   => __( 'Who prints the meta description, social sharing tags and the site-wide Schema.org data. With an SEO plugin (Rank Math, Yoast, All in One SEO, SEOPress, The SEO Framework) the theme steps back and only adds Book, the publications list and FAQ data to the plugin\'s own graph, so nothing is printed twice.', 'langgam-fikir' ),
                    'fields' => array(
                        'seo_mode' => $f( 'select', __( 'SEO output', 'langgam-fikir' ), 'auto', __( 'Automatic is right for almost every site.', 'langgam-fikir' ), array( 'choices' => array(
                            'auto'   => __( 'Automatic: the SEO plugin if one is active, otherwise the theme', 'langgam-fikir' ),
                            'theme'  => __( 'Always the theme (switch the plugin\'s meta and schema off)', 'langgam-fikir' ),
                            'plugin' => __( 'Never the theme for meta and site-wide schema', 'langgam-fikir' ),
                        ) ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Google Preferred Sources', 'langgam-fikir' ),
                    'desc'   => __( 'Readers who add this site as a preferred source in Google Search see its new articles first in Top Stories, marked "Preferred", and highlighted in AI Mode and AI Overviews. This shows an "Add as a preferred source on Google" button in the theme\'s colours. A click adds the site without leaving the page, or opens Google\'s page if its script is blocked.', 'langgam-fikir' ),
                    'fields' => array(
                        'gps_enabled'   => $f( 'checkbox', __( 'Show the preferred source button', 'langgam-fikir' ), 0, __( 'Check the status below first: Google must already list the site.', 'langgam-fikir' ) ),
                        'gps_on_posts'  => $f( 'checkbox', __( 'As a card after articles', 'langgam-fikir' ), 1 ),
                        'gps_on_books'  => $f( 'checkbox', __( 'As a card on book pages', 'langgam-fikir' ), 0 ),
                        'gps_on_footer' => $f( 'checkbox', __( 'As a small button in the footer', 'langgam-fikir' ), 1, __( 'Elsewhere, use the [preferred_source] shortcode, or [preferred_source style="button"] for the button alone.', 'langgam-fikir' ) ),
                        'gps_heading'   => $f( 'text', __( 'Card heading', 'langgam-fikir' ), __( 'See {site} first on Google', 'langgam-fikir' ), __( '{site} is replaced by the site name. Empty hides it.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'gps_text'      => $f( 'text', __( 'Card text', 'langgam-fikir' ), __( 'Add us as a preferred source and our new articles show up first in Google\'s Top Stories and AI answers.', 'langgam-fikir' ), __( 'Empty hides it.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                        'gps_label'     => $f( 'text', __( 'Button text', 'langgam-fikir' ), __( 'Add as preferred source', 'langgam-fikir' ) ),
                        'gps_script'    => $f( 'select', __( 'Google\'s button script', 'langgam-fikir' ), 'near', '', array( 'choices' => array(
                            'near' => __( 'Load it when a reader scrolls near the button (adds without leaving the page)', 'langgam-fikir' ),
                            'link' => __( 'Never load it: the button opens Google\'s page (no request to Google until clicked)', 'langgam-fikir' ),
                        ) ) ),
                        'gps_status'    => $f( 'status', __( 'Status', 'langgam-fikir' ), '', '', array( 'callback' => 'langgam_fikir_gps_status_html' ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Share Buttons', 'langgam-fikir' ),
                    'desc'   => __( 'The buttons visitors use to share a book, article or page, and where they appear.', 'langgam-fikir' ),
                    'fields' => array(
                        'share_whatsapp' => $f( 'checkbox', __( 'WhatsApp', 'langgam-fikir' ), 1 ),
                        'share_facebook' => $f( 'checkbox', __( 'Facebook', 'langgam-fikir' ), 1 ),
                        'share_x' => $f( 'checkbox', __( 'X', 'langgam-fikir' ), 1 ),
                        'share_linkedin' => $f( 'checkbox', __( 'LinkedIn', 'langgam-fikir' ), 0 ),
                        'share_telegram' => $f( 'checkbox', __( 'Telegram', 'langgam-fikir' ), 1 ),
                        'share_threads' => $f( 'checkbox', __( 'Threads', 'langgam-fikir' ), 0 ),
                        'share_bluesky' => $f( 'checkbox', __( 'Bluesky', 'langgam-fikir' ), 0 ),
                        'share_reddit' => $f( 'checkbox', __( 'Reddit', 'langgam-fikir' ), 0 ),
                        'share_pinterest' => $f( 'checkbox', __( 'Pinterest', 'langgam-fikir' ), 0 ),
                        'share_tumblr' => $f( 'checkbox', __( 'Tumblr', 'langgam-fikir' ), 0 ),
                        'share_line' => $f( 'checkbox', __( 'LINE', 'langgam-fikir' ), 0 ),
                        'share_copy' => $f( 'checkbox', __( 'Copy link button', 'langgam-fikir' ), 1 ),
                        'share_on_books' => $f( 'checkbox', __( 'Show on book pages', 'langgam-fikir' ), 1 ),
                        'share_on_posts' => $f( 'checkbox', __( 'Show on articles', 'langgam-fikir' ), 1 ),
                        'share_on_pages' => $f( 'checkbox', __( 'Show on pages (About and other standard pages)', 'langgam-fikir' ), 1, __( 'The Contact and Privacy Policy pages never show it.', 'langgam-fikir' ) ),
                    ),
                ),
            ),
        ),

        /* ------------------------------------------------------ Labels tab */
        'labels'   => array(
            'label' => __( 'Labels & 404', 'langgam-fikir' ),
            'icon'  => 'dashicons-editor-textcolor',
            'cards' => array(
                array(
                    'title'  => __( 'Buttons', 'langgam-fikir' ),
                    'desc'   => __( 'Button text used across the site.', 'langgam-fikir' ),
                    'fields' => array(
                        'label_learn_more' => $f( 'text', __( 'Book card: learn more', 'langgam-fikir' ), __( 'Learn More', 'langgam-fikir' ) ),
                        'label_read_more'  => $f( 'text', __( 'Article card: read more', 'langgam-fikir' ), __( 'Read More', 'langgam-fikir' ) ),
                        'lbl_share'        => $f( 'text', __( 'Share bar label', 'langgam-fikir' ), __( 'Share:', 'langgam-fikir' ) ),
                        'lbl_follow_us'    => $f( 'text', __( 'Social profiles label', 'langgam-fikir' ), __( 'Follow us', 'langgam-fikir' ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Book Information Labels', 'langgam-fikir' ),
                    'desc'   => __( 'The labels in the information card on each book page.', 'langgam-fikir' ),
                    'fields' => array(
                        'lbl_author' => $f( 'text', __( 'Author', 'langgam-fikir' ), __( 'Author', 'langgam-fikir' ) ),
                        'lbl_translator' => $f( 'text', __( 'Translator', 'langgam-fikir' ), __( 'Translator', 'langgam-fikir' ) ),
                        'lbl_translated_from' => $f( 'text', __( 'Translated from', 'langgam-fikir' ), __( 'Translated from', 'langgam-fikir' ) ),
                        'lbl_editor' => $f( 'text', __( 'Editor', 'langgam-fikir' ), __( 'Editor', 'langgam-fikir' ) ),
                        'lbl_original_title' => $f( 'text', __( 'Original title', 'langgam-fikir' ), __( 'Original title', 'langgam-fikir' ) ),
                        'lbl_publisher' => $f( 'text', __( 'Publisher', 'langgam-fikir' ), __( 'Publisher', 'langgam-fikir' ) ),
                        'lbl_year' => $f( 'text', __( 'Year', 'langgam-fikir' ), __( 'Year', 'langgam-fikir' ) ),
                        'lbl_edition' => $f( 'text', __( 'Edition', 'langgam-fikir' ), __( 'Edition', 'langgam-fikir' ) ),
                        'lbl_series' => $f( 'text', __( 'Series', 'langgam-fikir' ), __( 'Series', 'langgam-fikir' ) ),
                        'lbl_format' => $f( 'text', __( 'Format', 'langgam-fikir' ), __( 'Format', 'langgam-fikir' ) ),
                        'lbl_pages' => $f( 'text', __( 'Pages', 'langgam-fikir' ), __( 'Pages', 'langgam-fikir' ) ),
                        'lbl_dimensions' => $f( 'text', __( 'Size', 'langgam-fikir' ), __( 'Size', 'langgam-fikir' ) ),
                        'lbl_isbn' => $f( 'text', __( 'ISBN', 'langgam-fikir' ), __( 'ISBN', 'langgam-fikir' ) ),
                        'lbl_oclc' => $f( 'text', __( 'OCLC number', 'langgam-fikir' ), __( 'OCLC number', 'langgam-fikir' ) ),
                        'lbl_category' => $f( 'text', __( 'Category', 'langgam-fikir' ), __( 'Category', 'langgam-fikir' ) ),
                        'lbl_topics' => $f( 'text', __( 'Topics (tags)', 'langgam-fikir' ), __( 'Topics', 'langgam-fikir' ) ),
                    ),
                ),
                array(
                    'title'  => __( 'Browsing and Sorting', 'langgam-fikir' ),
                    'desc'   => __( 'The category and topic filters and the sort menu on the Publications archive and the category and tag pages.', 'langgam-fikir' ),
                    'fields' => array(
                        'lbl_browse_category' => $f( 'text', __( 'Category filter heading', 'langgam-fikir' ), __( 'Browse by category', 'langgam-fikir' ) ),
                        'lbl_browse_topics'   => $f( 'text', __( 'Topic filter heading', 'langgam-fikir' ), __( 'Browse by topic', 'langgam-fikir' ) ),
                        'lbl_all'             => $f( 'text', __( '"All" chip', 'langgam-fikir' ), __( 'All', 'langgam-fikir' ) ),
                        'lbl_sort_by'         => $f( 'text', __( 'Sort menu label', 'langgam-fikir' ), __( 'Sort by', 'langgam-fikir' ) ),
                        'lbl_sort_newest'     => $f( 'text', __( 'Sort: newest', 'langgam-fikir' ), __( 'Newest first', 'langgam-fikir' ) ),
                        'lbl_sort_oldest'     => $f( 'text', __( 'Sort: oldest', 'langgam-fikir' ), __( 'Oldest first', 'langgam-fikir' ) ),
                        'lbl_sort_title'      => $f( 'text', __( 'Sort: title', 'langgam-fikir' ), __( 'Title A to Z', 'langgam-fikir' ) ),
                        'lbl_apply'           => $f( 'text', __( 'Apply button', 'langgam-fikir' ), __( 'Apply', 'langgam-fikir' ) ),
                        'lbl_titles_count'    => $f( 'text', __( 'Result count', 'langgam-fikir' ), __( '{n} titles', 'langgam-fikir' ), __( 'Use {n} for the number of books.', 'langgam-fikir' ) ),
                    ),
                ),
                array(
                    'title'  => __( '404 Page', 'langgam-fikir' ),
                    'desc'   => __( 'The "page not found" screen: a bookshelf with a gap, one random quip, a message and a few books to try instead.', 'langgam-fikir' ),
                    'fields' => array(
                        'error_404_heading'     => $f( 'text', __( 'Heading', 'langgam-fikir' ), __( 'This page has wandered off the shelf.', 'langgam-fikir' ) ),
                        'error_404_text'        => $f( 'textarea', __( 'Message', 'langgam-fikir' ), __( "We looked under every cover, behind the footnotes and between the lines. Nothing.\n\nThe page you wanted may have moved, been renamed, or never existed outside someone's imagination (which, to be fair, is where most good books begin).", 'langgam-fikir' ), $para, array( 'rows' => 5 ) ),
                        'error_404_quips'       => $f( 'textarea', __( 'Quips', 'langgam-fikir' ), __( "Misshelved, not lost. Probably.\nEven the best index misses an entry.\nThis chapter has been left intentionally blank.\nPlot twist: the link was broken all along.\nThe author is as surprised as you are.\nOur editors have been notified. They are pretending to be shocked.\nIt was here a minute ago. We checked the margins.", 'langgam-fikir' ), __( 'One per line. A different one is shown at random each time. Empty hides it.', 'langgam-fikir' ), array( 'rows' => 8, 'allow_empty' => true ) ),
                        'error_404_home_label'  => $f( 'text', __( 'Home button', 'langgam-fikir' ), __( 'Take me home', 'langgam-fikir' ) ),
                        'error_404_books_label' => $f( 'text', __( 'Books button', 'langgam-fikir' ), __( 'Browse Books', 'langgam-fikir' ), '', array( 'allow_empty' => true ) ),
                        'error_404_suggest'     => $f( 'text', __( 'Suggested books heading', 'langgam-fikir' ), __( 'While you are here, these are definitely on the shelf', 'langgam-fikir' ), __( 'Shows three books under the message. Empty hides them.', 'langgam-fikir' ), array( 'allow_empty' => true ) ),
                    ),
                ),
            ),
        ),
    );

    // The profile cards go after Search Engines and Google Preferred Sources, before Share Buttons.
    array_splice( $schema['social']['cards'], 2, 0, $social_cards );

    return $schema;
}

/**
 * All extra fields, flattened: key => field definition.
 */
function langgam_fikir_extra_fields() {
    static $fields = null;
    if ( null !== $fields ) {
        return $fields;
    }
    $fields = array();
    foreach ( langgam_fikir_extra_options_schema() as $tab ) {
        foreach ( $tab['cards'] as $card ) {
            $fields += $card['fields'];
        }
    }
    return $fields;
}

/**
 * Defaults for every extra field (merged into langgam_fikir_option_defaults()).
 */
function langgam_fikir_extra_option_defaults() {
    $defaults = array();
    foreach ( langgam_fikir_extra_fields() as $key => $field ) {
        $defaults[ $key ] = $field['default'];
    }
    return $defaults;
}

/**
 * Sanitise the extra fields from a submitted options array.
 *
 * @param array $input Raw submitted options.
 * @return array
 */
function langgam_fikir_sanitize_extra_options( $input ) {
    $input  = is_array( $input ) ? $input : array();
    $clean  = array();
    $schemes = langgam_fikir_color_schemes();

    foreach ( langgam_fikir_extra_fields() as $key => $field ) {
        if ( 'checklist' === $field['type'] ) {
            // Submitted as an array of ticked keys (or already stored as a comma list).
            $picked = isset( $input[ $key ] ) ? $input[ $key ] : array();
            $picked = is_array( $picked ) ? $picked : explode( ',', (string) $picked );
            $picked = array_values( array_intersect( array_keys( $field['choices'] ), array_map( 'trim', array_map( 'strval', wp_unslash( $picked ) ) ) ) );
            if ( ! $picked && ! empty( $field['min_one'] ) ) {
                $picked = array( $field['min_one'] );
            }
            $clean[ $key ] = implode( ',', $picked );
            continue;
        }

        $raw = isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ? wp_unslash( (string) $input[ $key ] ) : '';

        if ( 'status' === $field['type'] ) {
            continue;
        }

        switch ( $field['type'] ) {
            case 'scheme':
                $clean[ $key ] = isset( $schemes[ $raw ] ) ? $raw : $field['default'];
                break;
            case 'select':
                $clean[ $key ] = isset( $field['choices'][ $raw ] ) ? $raw : $field['default'];
                break;
            case 'color':
                $clean[ $key ] = (string) sanitize_hex_color( $raw );
                break;
            case 'checkbox':
                $clean[ $key ] = ! empty( $input[ $key ] ) ? 1 : 0;
                break;
            case 'number':
                $clean[ $key ] = '' === $raw ? $field['default'] : max( $field['min'], min( $field['max'], absint( $raw ) ) );
                break;
            case 'slug':
                $clean[ $key ] = function_exists( 'langgam_fikir_login_address_clean_slug' )
                    ? langgam_fikir_login_address_clean_slug( $raw, $field['default'] )
                    : ( sanitize_title_with_dashes( $raw ) ? sanitize_title_with_dashes( $raw ) : $field['default'] );
                break;
            case 'image':
                $id            = absint( $raw );
                $clean[ $key ] = ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
                break;
            case 'email':
                $clean[ $key ] = sanitize_email( $raw );
                break;
            case 'url':
                $clean[ $key ] = esc_url_raw( $raw );
                break;
            case 'textarea':
                $clean[ $key ] = sanitize_textarea_field( $raw );
                break;
            default:
                $clean[ $key ] = sanitize_text_field( $raw );
        }
    }

    // The redirect must never be the login itself.
    if ( isset( $clean['login_slug'], $clean['login_redirect'] ) && $clean['login_slug'] === $clean['login_redirect'] ) {
        $clean['login_redirect'] = '404' === $clean['login_slug'] ? 'not-found' : '404';
    }

    return $clean;
}

/**
 * A piece of editable text: the saved value, or the default when it was left blank.
 * Fields flagged allow_empty keep a deliberately blank value (so the element can be hidden).
 *
 * @param string $key Option key.
 * @return string
 */
function langgam_fikir_text( $key ) {
    $fields  = langgam_fikir_extra_fields();
    $options = get_option( 'langgam_fikir_options', array() );
    $default = isset( $fields[ $key ] ) ? $fields[ $key ]['default'] : '';

    if ( is_array( $options ) && array_key_exists( $key, $options ) ) {
        $value = (string) $options[ $key ];
        if ( '' !== $value ) {
            return $value;
        }
        if ( isset( $fields[ $key ]['allow_empty'] ) ) {
            return '';
        }
    }

    return (string) $default;
}

/**
 * Escaped paragraphs from a plain-text field (blank line = new paragraph).
 */
function langgam_fikir_paragraphs( $text ) {
    return wp_kses_post( wpautop( esc_html( $text ) ) );
}

/**
 * One-time fix (2.17.2): the founding year is 2025, not 2015. Saved Theme Options that still
 * carry the old default wording are corrected; anything else typed by hand is left alone.
 */
function langgam_fikir_fix_founding_year() {
    if ( get_option( 'langgam_fikir_founding_year_fixed' ) ) {
        return;
    }
    $options = get_option( 'langgam_fikir_options' );
    if ( is_array( $options ) ) {
        $map = array(
            'Independent publisher · Since 2015' => 'Independent publisher · Since 2025',
            'Penerbit bebas · Sejak 2015'        => 'Penerbit bebas · Sejak 2025',
            'Publishing since 2015'              => 'Publishing since 2025',
            'Menerbitkan sejak 2015'             => 'Menerbitkan sejak 2025',
            'Founded in 2015, we'                => 'Founded in 2025, we',
            'Ditubuhkan pada 2015, kami'         => 'Ditubuhkan pada 2025, kami',
        );
        $changed = false;
        foreach ( array( 'hero_eyebrow', 'highlight_3', 'about_mission_text' ) as $key ) {
            if ( isset( $options[ $key ] ) && is_string( $options[ $key ] ) ) {
                $new = strtr( $options[ $key ], $map );
                if ( $new !== $options[ $key ] ) {
                    $options[ $key ] = $new;
                    $changed         = true;
                }
            }
        }
        if ( $changed ) {
            update_option( 'langgam_fikir_options', $options );
        }
    }
    update_option( 'langgam_fikir_founding_year_fixed', 1, false );
}
add_action( 'init', 'langgam_fikir_fix_founding_year', 5 );
