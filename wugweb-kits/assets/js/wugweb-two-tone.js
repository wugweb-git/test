/* "Grey text" format for the Two-tone title style (owner, 11 Dec 2026): select words in a heading or title and
 * press Grey text in the toolbar; they are wrapped in <span class="t-muted"> and show in --fg-muted. */
(function (wp) {
  if (!wp || !wp.richText || !wp.blockEditor) return;
  var el = wp.element.createElement, RT = wp.richText, BE = wp.blockEditor;
  var NAME = 'wugweb/muted';
  RT.registerFormatType(NAME, {
    title: 'Grey text', tagName: 'span', className: 't-muted',
    edit: function (props) {
      return el(BE.RichTextToolbarButton, {
        icon: 'editor-textcolor', title: 'Grey text', isActive: props.isActive,
        onClick: function () { props.onChange(RT.toggleFormat(props.value, { type: NAME })); }
      });
    }
  });
})(window.wp);
