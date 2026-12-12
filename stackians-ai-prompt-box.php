<?php
/**
 * Plugin Name: Stackians AI Prompt Box
 * Plugin URI:  https://stackians.com/
 * Description: Turns Stackians AI Agent Markdown blueprint blocks into a sleek, compact action bar with 1-click Copy Prompt, Download .md, and optional collapsible preview. Loads zero assets on pages without a prompt block.
 * Version:     1.1.0
 * Author:      Stackians (Muhammad Ali Raza)
 * Author URI:  https://stackians.com/
 * License:     GPLv2 or later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output lightweight CSS and JS only on singular views that contain a Stackians AI prompt block.
 */
function stackians_ai_prompt_box_assets() {
	if ( ! is_singular() ) {
		return;
	}

	global $post;
	if ( ! $post || empty( $post->post_content ) || strpos( $post->post_content, 'stackians-ai-prompt' ) === false ) {
		return;
	}
	?>
	<style id="stackians-ai-prompt-box-css">
		pre.stackians-ai-prompt {
			display: none;
		}
		.stackians-ai-prompt-wrap {
			background: #0b0d10;
			border: 1px solid rgba(255, 255, 255, 0.12);
			border-radius: 12px;
			margin: 24px 0;
			overflow: hidden;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
		}
		.stackians-ai-prompt-bar {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 14px 18px;
		}
		.stackians-ai-prompt-meta {
			display: flex;
			align-items: center;
			gap: 10px;
		}
		.stackians-ai-prompt-dot {
			width: 8px;
			height: 8px;
			border-radius: 50%;
			background: #00b8ff;
			flex-shrink: 0;
			display: inline-block;
		}
		.stackians-ai-prompt-title {
			color: #f3f6fa;
			font-size: 14px;
			font-weight: 600;
			line-height: 1.3;
		}
		.stackians-ai-prompt-sub {
			color: #94a3b8;
			font-size: 12px;
			margin-top: 2px;
		}
		.stackians-ai-prompt-actions {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.stackians-ai-btn {
			cursor: pointer;
			border: 1px solid rgba(255, 255, 255, 0.16);
			background: rgba(255, 255, 255, 0.06);
			color: #ffffff;
			font-size: 13px;
			font-weight: 600;
			padding: 8px 14px;
			border-radius: 8px;
			transition: background 0.16s ease, border-color 0.16s ease;
		}
		.stackians-ai-btn:hover {
			background: rgba(255, 255, 255, 0.12);
			border-color: rgba(255, 255, 255, 0.3);
		}
		.stackians-ai-btn-primary {
			background: #00b8ff;
			border-color: #00b8ff;
			color: #0b0d10;
		}
		.stackians-ai-btn-primary:hover {
			background: #33c7ff;
			border-color: #33c7ff;
		}
		.stackians-ai-btn-ghost {
			background: transparent;
			border-color: transparent;
			color: #94a3b8;
			padding: 8px 10px;
		}
		.stackians-ai-btn-ghost:hover {
			background: rgba(255, 255, 255, 0.06);
			border-color: transparent;
			color: #f3f6fa;
		}
		.stackians-ai-prompt-wrap pre.stackians-ai-prompt.is-open {
			display: block !important;
			margin: 0 !important;
			padding: 16px 18px !important;
			background: rgba(255, 255, 255, 0.02) !important;
			border: 0 !important;
			border-top: 1px solid rgba(255, 255, 255, 0.08) !important;
			color: #cbd5e1 !important;
			font-size: 13px !important;
			line-height: 1.6 !important;
			max-height: 320px;
			overflow: auto;
			white-space: pre-wrap;
			word-break: break-word;
		}
		.stackians-ai-prompt-wrap pre.stackians-ai-prompt code {
			background: transparent !important;
			color: inherit !important;
			padding: 0 !important;
		}
	</style>
	<script id="stackians-ai-prompt-box-js">
		document.addEventListener("DOMContentLoaded", function () {
			var blocks = document.querySelectorAll("pre.stackians-ai-prompt");
			blocks.forEach(function (pre) {
				if (pre.dataset.stackiansEnhanced === "1") {
					return;
				}
				pre.dataset.stackiansEnhanced = "1";

				var codeEl = pre.querySelector("code");
				var rawText = (codeEl ? codeEl.textContent : pre.textContent || "").trim();
				var slug = (window.location.pathname.replace(/^\/|\/$/g, "").split("/").pop() || "stackians-blueprint") + "-ai-prompt.md";
				var filename = pre.getAttribute("data-filename") || slug;

				var wrap = document.createElement("div");
				wrap.className = "stackians-ai-prompt-wrap";

				var bar = document.createElement("div");
				bar.className = "stackians-ai-prompt-bar";

				var meta = document.createElement("div");
				meta.className = "stackians-ai-prompt-meta";
				meta.innerHTML =
					'<span class="stackians-ai-prompt-dot"></span>' +
					'<div>' +
					'<div class="stackians-ai-prompt-title">AI Agent Implementation Prompt</div>' +
					'<div class="stackians-ai-prompt-sub">Paste into Cursor, Claude Code, Antigravity, or ChatGPT</div>' +
					'</div>';

				var actions = document.createElement("div");
				actions.className = "stackians-ai-prompt-actions";

				var copyBtn = document.createElement("button");
				copyBtn.type = "button";
				copyBtn.className = "stackians-ai-btn stackians-ai-btn-primary";
				copyBtn.textContent = "Copy Prompt";
				copyBtn.addEventListener("click", function () {
					var done = function () {
						copyBtn.textContent = "Copied!";
						setTimeout(function () { copyBtn.textContent = "Copy Prompt"; }, 2000);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(rawText).then(done);
					} else {
						var ta = document.createElement("textarea");
						ta.value = rawText;
						document.body.appendChild(ta);
						ta.select();
						document.execCommand("copy");
						document.body.removeChild(ta);
						done();
					}
				});

				var dlBtn = document.createElement("button");
				dlBtn.type = "button";
				dlBtn.className = "stackians-ai-btn";
				dlBtn.textContent = "Download .md";
				dlBtn.addEventListener("click", function () {
					var blob = new Blob([rawText + "\n"], { type: "text/markdown;charset=utf-8" });
					var url = URL.createObjectURL(blob);
					var a = document.createElement("a");
					a.href = url;
					a.download = filename;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
				});

				var toggleBtn = document.createElement("button");
				toggleBtn.type = "button";
				toggleBtn.className = "stackians-ai-btn stackians-ai-btn-ghost";
				toggleBtn.textContent = "Preview";
				toggleBtn.addEventListener("click", function () {
					var open = pre.classList.toggle("is-open");
					toggleBtn.textContent = open ? "Hide" : "Preview";
				});

				actions.appendChild(copyBtn);
				actions.appendChild(dlBtn);
				actions.appendChild(toggleBtn);
				bar.appendChild(meta);
				bar.appendChild(actions);

				pre.parentNode.insertBefore(wrap, pre);
				wrap.appendChild(bar);
				wrap.appendChild(pre);
			});
		});
	</script>
	<?php
}
add_action( 'wp_footer', 'stackians_ai_prompt_box_assets', 99 );
