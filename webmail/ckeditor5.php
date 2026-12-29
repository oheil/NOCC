<?php
/**
 * Integration of ckeditor5
 *
 * Copyright 2020 Oliver Heil <oheil@heilbit.de>
 *
 * This file is part of NOCC. NOCC is free software under the terms of the
 * GNU General Public License. You should have received a copy of the license
 * along with NOCC.  If not, see <http://www.gnu.org/licenses/>.
 *
 * @package    NOCC
 * @license    http://www.gnu.org/licenses/ GNU General Public License
 * @version    SVN: $Id: ckeditor5.php 2835 2019-11-15 16:15:51Z oheil $
 */

print("\n".'<link rel="stylesheet" href="ckeditor5/ckeditor5/ckeditor5.css" />');
print("\n".'<link rel="stylesheet" href="ckeditor5/ckeditor5/ckeditor5-editor.css" />');
print("\n".'<link rel="stylesheet" href="ckeditor5/ckeditor5/ckeditor5-content.css" />');
print("\n".'<script src="ckeditor5/ckeditor5/ckeditor5.umd.js"></script>');
$lang="''";
if( is_file("ckeditor5/ckeditor5/translations/".$_SESSION['nocc_lang'].".umd.js") ) {
	print("\n".'<script src="ckeditor5/ckeditor5/translations/'.$_SESSION['nocc_lang'].'.umd.js"></script>');
	$lang="'de'";
}
print("\n".'<script type="text/javascript">');
print("\n");
?>
// The two functions below are only example code and not working yet
//   see https://ckeditor.com/docs/ckeditor5/latest/features/autosave.html
function saveData( data ) {
	return new Promise( resolve => {
		setTimeout( () => {
			/* console.log( 'Saved', data ); */
			resolve();
		}, "not implemented" );
	} );
}
function displayStatus( editor ) {
	/* no status bar in ckeditor5 */
}
const {
	ClassicEditor,
	Autosave,
	Essentials,
	Paragraph,
	Autoformat,
	TextTransformation,
	Bold,
	TableToolbar,
	Emoji,
	FontBackgroundColor,
	FontColor,
	FontFamily,
	FontSize,
	GeneralHtmlSupport,
	Heading,
	ImageInline,
	ImageToolbar,
	ImageUpload,
	ImageTextAlternative,
	ImageInsertViaUrl,
	AutoImage,
	ImageStyle,
	Indent,
	IndentBlock,
	Italic,
	Link,
	AutoLink,
	AdjacentListsSupport,
	List,
	ImageUtils,
	ImageEditing,
	PlainTableOutput,
	Strikethrough,
	Style,
	TableCaption,
	Table,
	Alignment,
	Underline,
	MediaEmbed,
	MediaEmbedStyle,
	MediaEmbedToolbar,
	Markdown,
	PasteFromMarkdownExperimental,
	Code,
	Subscript,
	Superscript,
	Highlight,
	BlockQuote,
	HorizontalLine,
	CodeBlock,
	ImageBlock,
	LinkImage,
	ImageCaption,
	TodoList,
	ShowBlocks,
	SourceEditing,
	HtmlComment,
	TextPartLanguage
} = CKEDITOR;
const LICENSE_KEY = 'GPL';
const editorConfig = {
	attachTo: document.querySelector('#mail_body'),
	root: {
		placeholder: 'Type or paste your content here!',
	},
	language: {
		ui: <?php printf("%s",$lang); ?>,
	},
	toolbar: {
		items: [
			'undo',
			'redo',
			'|',
			'sourceEditing',
			'showBlocks',
			'|',
			'heading',
			'style',
			'|',
			'fontSize',
			'fontFamily',
			'fontColor',
			'fontBackgroundColor',
			'|',
			'bold',
			'italic',
			'underline',
			'|',
			'link',
			'uploadImage',
			'insertTable',
			'highlight',
			'blockQuote',
			'codeBlock',
			'|',
			'alignment',
			'|',
			'bulletedList',
			'numberedList',
			'todoList',
			'outdent',
			'indent'
		],
		shouldNotGroupWhenFull: false
	},
	plugins: [
		AdjacentListsSupport,
		Alignment,
		Autoformat,
		AutoImage,
		AutoLink,
		Autosave,
		BlockQuote,
		Bold,
		Code,
		CodeBlock,
		Emoji,
		Essentials,
		FontBackgroundColor,
		FontColor,
		FontFamily,
		FontSize,
		GeneralHtmlSupport,
		Heading,
		Highlight,
		HorizontalLine,
		HtmlComment,
		ImageBlock,
		ImageCaption,
		ImageEditing,
		ImageInline,
		ImageInsertViaUrl,
		ImageStyle,
		ImageTextAlternative,
		ImageToolbar,
		ImageUpload,
		ImageUtils,
		Indent,
		IndentBlock,
		Italic,
		Link,
		LinkImage,
		List,
		Markdown,
		MediaEmbed,
		MediaEmbedStyle,
		MediaEmbedToolbar,
		Paragraph,
		PasteFromMarkdownExperimental,
		PlainTableOutput,
		ShowBlocks,
		SourceEditing,
		Strikethrough,
		Style,
		Subscript,
		Superscript,
		Table,
		TableCaption,
		TableToolbar,
		TextPartLanguage,
		TextTransformation,
		TodoList,
		Underline
	],
	licenseKey: LICENSE_KEY,
	autosave: {
		save( mail_body ) {
			return saveData( mail_body.getData() );
		}
	},
	fontFamily: {
		supportAllValues: true
	},
	fontSize: {
		options: [10, 12, 14, 'default', 18, 20, 22],
		supportAllValues: true
	},
	heading: {
		options: [
			{
				model: 'paragraph',
				title: 'Paragraph',
				class: 'ck-heading_paragraph'
			},
			{
				model: 'heading1',
				view: 'h1',
				title: 'Heading 1',
				class: 'ck-heading_heading1'
			},
			{
				model: 'heading2',
				view: 'h2',
				title: 'Heading 2',
				class: 'ck-heading_heading2'
			},
			{
				model: 'heading3',
				view: 'h3',
				title: 'Heading 3',
				class: 'ck-heading_heading3'
			},
			{
				model: 'heading4',
				view: 'h4',
				title: 'Heading 4',
				class: 'ck-heading_heading4'
			},
			{
				model: 'heading5',
				view: 'h5',
				title: 'Heading 5',
				class: 'ck-heading_heading5'
			},
			{
				model: 'heading6',
				view: 'h6',
				title: 'Heading 6',
				class: 'ck-heading_heading6'
			}
		]
	},
	htmlSupport: {
		allow: [
			{
				name: /^.*$/,
				styles: true,
				attributes: true,
				classes: true
			}
		]
	},
	image: {
		toolbar: ['toggleImageCaption', 'imageTextAlternative', '|', 'imageStyle:inline', 'imageStyle:wrapText', 'imageStyle:breakText']
	},
	link: {
		addTargetToExternalLinks: true,
		defaultProtocol: 'https://',
		decorators: {
			toggleDownloadable: {
				mode: 'manual',
				label: 'Downloadable',
				attributes: {
					download: 'file'
				}
			}
		}
	},
	mediaEmbed: {
		toolbar: ['mediaEmbed:breakText', 'mediaEmbed:wrapText']
	},
	menuBar: {
		isVisible: true
	},
	style: {
		definitions: [
			{
				name: 'Article category',
				element: 'h3',
				classes: ['category']
			},
			{
				name: 'Title',
				element: 'h2',
				classes: ['document-title']
			},
			{
				name: 'Subtitle',
				element: 'h3',
				classes: ['document-subtitle']
			},
			{
				name: 'Info box',
				element: 'p',
				classes: ['info-box']
			},
			{
				name: 'CTA Link Primary',
				element: 'a',
				classes: ['button', 'button--green']
			},
			{
				name: 'CTA Link Secondary',
				element: 'a',
				classes: ['button', 'button--black']
			},
			{
				name: 'Marker',
				element: 'span',
				classes: ['marker']
			},
			{
				name: 'Spoiler',
				element: 'span',
				classes: ['spoiler']
			}
		]
	},
	table: {
		contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
	}
};
ClassicEditor
	.create(editorConfig)
	.then( mail_body => {
		window.editor = mail_body;
		displayStatus( mail_body );
	});
<?php
print('</script>');








