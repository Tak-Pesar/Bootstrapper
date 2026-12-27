[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pageBlockEmbedPost

# pageBlockEmbedPost

An embedded post

```tl
pageBlockEmbedPost#f259a80b url:string webpage_id:long author_photo_id:long author:string date:int blocks:Vector<PageBlock> caption:PageCaption = PageBlock;
```

* ID : `#f259a80b`
* Schema : API , Layer 233
* Added : [Layer 59](../../layer/59/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pageBlockEmbedPost/](https://tl.liveproto.dev/constructor/pageBlockEmbedPost/)
* Telegram docs : [core.telegram.org/constructor/pageBlockEmbedPost](https://core.telegram.org/constructor/pageBlockEmbedPost)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | Web page URL |
| `webpage_id` | `long` | Required | ID of generated webpage preview |
| `author_photo_id` | `long` | Required | ID of the author's photo |
| `author` | `string` | Required | Author name |
| `date` | `int` | Required | Creation date |
| `blocks` | `Vector<`[`PageBlock`](../../type/PageBlock/README.md)`>` | Required | Post contents |
| `caption` | [`PageCaption`](../../type/PageCaption/README.md) | Required | Caption |

## Type

[`PageBlock`](../../type/PageBlock/README.md)

Other constructors of this type : [`pageBlockUnsupported`](../../constructor/pageBlockUnsupported/README.md) , [`pageBlockTitle`](../../constructor/pageBlockTitle/README.md) , [`pageBlockSubtitle`](../../constructor/pageBlockSubtitle/README.md) , [`pageBlockAuthorDate`](../../constructor/pageBlockAuthorDate/README.md) , [`pageBlockHeader`](../../constructor/pageBlockHeader/README.md) , [`pageBlockSubheader`](../../constructor/pageBlockSubheader/README.md) , [`pageBlockParagraph`](../../constructor/pageBlockParagraph/README.md) , [`pageBlockPreformatted`](../../constructor/pageBlockPreformatted/README.md) , [`pageBlockFooter`](../../constructor/pageBlockFooter/README.md) , [`pageBlockDivider`](../../constructor/pageBlockDivider/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockPullquote`](../../constructor/pageBlockPullquote/README.md) , [`pageBlockPhoto`](../../constructor/pageBlockPhoto/README.md) , [`pageBlockVideo`](../../constructor/pageBlockVideo/README.md) , [`pageBlockCover`](../../constructor/pageBlockCover/README.md) , [`pageBlockEmbed`](../../constructor/pageBlockEmbed/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) , [`pageBlockSlideshow`](../../constructor/pageBlockSlideshow/README.md) , [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockKicker`](../../constructor/pageBlockKicker/README.md) , [`pageBlockTable`](../../constructor/pageBlockTable/README.md) , [`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md) , [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md) , [`pageBlockRelatedArticles`](../../constructor/pageBlockRelatedArticles/README.md) , [`pageBlockMap`](../../constructor/pageBlockMap/README.md) , [`pageBlockHeading1`](../../constructor/pageBlockHeading1/README.md) , [`pageBlockHeading2`](../../constructor/pageBlockHeading2/README.md) , [`pageBlockHeading3`](../../constructor/pageBlockHeading3/README.md) , [`pageBlockHeading4`](../../constructor/pageBlockHeading4/README.md) , [`pageBlockHeading5`](../../constructor/pageBlockHeading5/README.md) , [`pageBlockHeading6`](../../constructor/pageBlockHeading6/README.md) , [`pageBlockMath`](../../constructor/pageBlockMath/README.md) , [`pageBlockThinking`](../../constructor/pageBlockThinking/README.md) , [`inputPageBlockMap`](../../constructor/inputPageBlockMap/README.md) , [`pageBlockBlockquoteBlocks`](../../constructor/pageBlockBlockquoteBlocks/README.md) , [`pageBlockButtonRow`](../../constructor/pageBlockButtonRow/README.md) , [`pageBlockDocument`](../../constructor/pageBlockDocument/README.md)

## Related

[`pageBlockEmbed`](../../constructor/pageBlockEmbed/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) , [`pageBlockCover`](../../constructor/pageBlockCover/README.md) , [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md)

## Layer history

* [Layer 88](../../layer/88/README.md) : Changed
* [Layer 61](../../layer/61/README.md) : Changed
* [Layer 59](../../layer/59/README.md) : Added
