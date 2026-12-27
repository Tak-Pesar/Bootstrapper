[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pageBlockEmbed

# pageBlockEmbed

An embedded webpage

```tl
pageBlockEmbed#a8718dc5 flags:# full_width:flags.0?true allow_scrolling:flags.3?true url:flags.1?string html:flags.2?string poster_photo_id:flags.4?long w:flags.5?int h:flags.5?int caption:PageCaption = PageBlock;
```

* ID : `#a8718dc5`
* Schema : API , Layer 233
* Added : [Layer 59](../../layer/59/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pageBlockEmbed/](https://tl.liveproto.dev/constructor/pageBlockEmbed/)
* Telegram docs : [core.telegram.org/constructor/pageBlockEmbed](https://core.telegram.org/constructor/pageBlockEmbed)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `full_width` | `true` | Flag `flags.0` | Whether the block should be full width |
| `allow_scrolling` | `true` | Flag `flags.3` | Whether scrolling should be allowed |
| `url` | `string` | Optional `flags.1` | Web page URL, if available |
| `html` | `string` | Optional `flags.2` | HTML-markup of the embedded page |
| `poster_photo_id` | `long` | Optional `flags.4` | Poster photo, if available |
| `w` | `int` | Optional `flags.5` | Block width, if known |
| `h` | `int` | Optional `flags.5` | Block height, if known |
| `caption` | [`PageCaption`](../../type/PageCaption/README.md) | Required | Caption |

## Type

[`PageBlock`](../../type/PageBlock/README.md)

Other constructors of this type : [`pageBlockUnsupported`](../../constructor/pageBlockUnsupported/README.md) , [`pageBlockTitle`](../../constructor/pageBlockTitle/README.md) , [`pageBlockSubtitle`](../../constructor/pageBlockSubtitle/README.md) , [`pageBlockAuthorDate`](../../constructor/pageBlockAuthorDate/README.md) , [`pageBlockHeader`](../../constructor/pageBlockHeader/README.md) , [`pageBlockSubheader`](../../constructor/pageBlockSubheader/README.md) , [`pageBlockParagraph`](../../constructor/pageBlockParagraph/README.md) , [`pageBlockPreformatted`](../../constructor/pageBlockPreformatted/README.md) , [`pageBlockFooter`](../../constructor/pageBlockFooter/README.md) , [`pageBlockDivider`](../../constructor/pageBlockDivider/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockPullquote`](../../constructor/pageBlockPullquote/README.md) , [`pageBlockPhoto`](../../constructor/pageBlockPhoto/README.md) , [`pageBlockVideo`](../../constructor/pageBlockVideo/README.md) , [`pageBlockCover`](../../constructor/pageBlockCover/README.md) , [`pageBlockEmbedPost`](../../constructor/pageBlockEmbedPost/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) , [`pageBlockSlideshow`](../../constructor/pageBlockSlideshow/README.md) , [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockKicker`](../../constructor/pageBlockKicker/README.md) , [`pageBlockTable`](../../constructor/pageBlockTable/README.md) , [`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md) , [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md) , [`pageBlockRelatedArticles`](../../constructor/pageBlockRelatedArticles/README.md) , [`pageBlockMap`](../../constructor/pageBlockMap/README.md) , [`pageBlockHeading1`](../../constructor/pageBlockHeading1/README.md) , [`pageBlockHeading2`](../../constructor/pageBlockHeading2/README.md) , [`pageBlockHeading3`](../../constructor/pageBlockHeading3/README.md) , [`pageBlockHeading4`](../../constructor/pageBlockHeading4/README.md) , [`pageBlockHeading5`](../../constructor/pageBlockHeading5/README.md) , [`pageBlockHeading6`](../../constructor/pageBlockHeading6/README.md) , [`pageBlockMath`](../../constructor/pageBlockMath/README.md) , [`pageBlockThinking`](../../constructor/pageBlockThinking/README.md) , [`inputPageBlockMap`](../../constructor/inputPageBlockMap/README.md) , [`pageBlockBlockquoteBlocks`](../../constructor/pageBlockBlockquoteBlocks/README.md) , [`pageBlockButtonRow`](../../constructor/pageBlockButtonRow/README.md) , [`pageBlockDocument`](../../constructor/pageBlockDocument/README.md)

## Related

[`pageBlockEmbedPost`](../../constructor/pageBlockEmbedPost/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) , [`pageBlockCover`](../../constructor/pageBlockCover/README.md) , [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md)

## Layer history

* [Layer 88](../../layer/88/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Changed
* [Layer 59](../../layer/59/README.md) : Added
