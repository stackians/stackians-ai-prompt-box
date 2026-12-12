# Stackians AI Prompt Box (WordPress Plugin)

A lightweight, single-file WordPress plugin that turns `<pre class="stackians-ai-prompt">` Markdown blueprint blocks into a sleek, compact action bar with:

- **1-click Copy Prompt** (clipboard API with fallback)
- **Download `.md`** (exports a clean `.md` file using `data-filename` or the post slug)
- **Collapsible Preview** (collapsed by default so articles stay clean and easy to read)
- **Zero bloat:** loads **0 bytes** of CSS or JS on any page that does not contain a `stackians-ai-prompt` block.

Built and maintained in production by [Stackians](https://stackians.com/) for our engineering guides and AI/MCP tutorials.

## Installation

1. Create a folder named `stackians-ai-prompt-box` inside `wp-content/plugins/` and place `stackians-ai-prompt-box.php` inside it (or upload as a `.zip` via **Plugins -> Add New -> Upload Plugin**).
2. Activate **Stackians AI Prompt Box** in WordPress Admin.

## Usage in Gutenberg / HTML

Add a standard Code block (or Custom HTML block) with the CSS class `stackians-ai-prompt` and an optional `data-filename` attribute:

```html
<pre class="wp-block-code stackians-ai-prompt" data-filename="my-ai-blueprint.md"><code># Implementation Blueprint

1. Describe the exact architecture or setup steps here.
2. Readers can copy or download this Markdown directly into Cursor, Claude Code, Antigravity, or ChatGPT.
</code></pre>
```

The plugin automatically wraps the block in a flat dark-and-cyan action bar while keeping your raw Markdown intact for search engines and AI readers.

## Live Examples & Guides

See it running live across our technical guides on the [Stackians Engineering Blog](https://stackians.com/blog/), including:
- [How to Connect GoHighLevel to n8n Using Webhooks and Custom APIs](https://stackians.com/blog/connect-gohighlevel-to-n8n-webhooks-api/)
- [Custom Headless CMS Architecture: Designing an API-First Content Platform](https://stackians.com/blog/custom-headless-cms-architecture-guide/)

## License

GPLv2 or later. Engineered by [Stackians](https://stackians.com/).
