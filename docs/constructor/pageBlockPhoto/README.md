[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pageBlockPhoto

# pageBlockPhoto

A photo

```tl
pageBlockPhoto#1759c560 flags:# spoiler:flags.1?true photo_id:long caption:PageCaption url:flags.0?string webpage_id:flags.0?long = PageBlock;
```

* ID : `#1759c560`
* Schema : API , Layer 233
* Added : [Layer 59](../../layer/59/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pageBlockPhoto/](https://tl.liveproto.dev/constructor/pageBlockPhoto/)
* Telegram docs : [core.telegram.org/constructor/pageBlockPhoto](https://core.telegram.org/constructor/pageBlockPhoto)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `spoiler` | `true` | Flag `flags.1` |  |
| `photo_id` | `long` | Required | Photo ID |
| `caption` | [`PageCaption`](../../type/PageCaption/README.md) | Required | Caption |
| `url` | `string` | Optional `flags.0` | HTTP URL of page the photo leads to when clicked |
| `webpage_id` | `long` | Optional `flags.0` | ID of preview of the page the photo leads to when clicked |

## Type

[`PageBlock`](../../type/PageBlock/README.md)

Other constructors of this type : [`pageBlockUnsupported`](../../constructor/pageBlockUnsupported/README.md) , [`pageBlockTitle`](../../constructor/pageBlockTitle/README.md) , [`pageBlockSubtitle`](../../constructor/pageBlockSubtitle/README.md) , [`pageBlockAuthorDate`](../../constructor/pageBlockAuthorDate/README.md) , [`pageBlockHeader`](../../constructor/pageBlockHeader/README.md) , [`pageBlockSubheader`](../../constructor/pageBlockSubheader/README.md) , [`pageBlockParagraph`](../../constructor/pageBlockParagraph/README.md) , [`pageBlockPreformatted`](../../constructor/pageBlockPreformatted/README.md) , [`pageBlockFooter`](../../constructor/pageBlockFooter/README.md) , [`pageBlockDivider`](../../constructor/pageBlockDivider/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockPullquote`](../../constructor/pageBlockPullquote/README.md) , [`pageBlockVideo`](../../constructor/pageBlockVideo/README.md) , [`pageBlockCover`](../../constructor/pageBlockCover/README.md) , [`pageBlockEmbed`](../../constructor/pageBlockEmbed/README.md) , [`pageBlockEmbedPost`](../../constructor/pageBlockEmbedPost/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) , [`pageBlockSlideshow`](../../constructor/pageBlockSlideshow/README.md) , [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockKicker`](../../constructor/pageBlockKicker/README.md) , [`pageBlockTable`](../../constructor/pageBlockTable/README.md) , [`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md) , [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md) , [`pageBlockRelatedArticles`](../../constructor/pageBlockRelatedArticles/README.md) , [`pageBlockMap`](../../constructor/pageBlockMap/README.md) , [`pageBlockHeading1`](../../constructor/pageBlockHeading1/README.md) , [`pageBlockHeading2`](../../constructor/pageBlockHeading2/README.md) , [`pageBlockHeading3`](../../constructor/pageBlockHeading3/README.md) , [`pageBlockHeading4`](../../constructor/pageBlockHeading4/README.md) , [`pageBlockHeading5`](../../constructor/pageBlockHeading5/README.md) , [`pageBlockHeading6`](../../constructor/pageBlockHeading6/README.md) , [`pageBlockMath`](../../constructor/pageBlockMath/README.md) , [`pageBlockThinking`](../../constructor/pageBlockThinking/README.md) , [`inputPageBlockMap`](../../constructor/inputPageBlockMap/README.md) , [`pageBlockBlockquoteBlocks`](../../constructor/pageBlockBlockquoteBlocks/README.md) , [`pageBlockButtonRow`](../../constructor/pageBlockButtonRow/README.md) , [`pageBlockDocument`](../../constructor/pageBlockDocument/README.md)

## Related

[`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) , [`pageBlockCover`](../../constructor/pageBlockCover/README.md) , [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md) , [`pageBlockDivider`](../../constructor/pageBlockDivider/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 88](../../layer/88/README.md) : Changed
* [Layer 59](../../layer/59/README.md) : Added
