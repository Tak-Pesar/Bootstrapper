[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / pageBlockOrderedList

# pageBlockOrderedList

Ordered list of IV blocks

```tl
pageBlockOrderedList#1fd6f6c1 flags:# reversed:flags.2?true items:Vector<PageListOrderedItem> start:flags.0?int type:flags.1?string = PageBlock;
```

* ID : `#1fd6f6c1`
* Schema : API , Layer 233
* Added : [Layer 88](../../layer/88/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/pageBlockOrderedList/](https://tl.liveproto.dev/constructor/pageBlockOrderedList/)
* Telegram docs : [core.telegram.org/constructor/pageBlockOrderedList](https://core.telegram.org/constructor/pageBlockOrderedList)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `reversed` | `true` | Flag `flags.2` |  |
| `items` | `Vector<`[`PageListOrderedItem`](../../type/PageListOrderedItem/README.md)`>` | Required | List items |
| `start` | `int` | Optional `flags.0` |  |
| `type` | `string` | Optional `flags.1` |  |

## Type

[`PageBlock`](../../type/PageBlock/README.md)

Other constructors of this type : [`pageBlockUnsupported`](../../constructor/pageBlockUnsupported/README.md) , [`pageBlockTitle`](../../constructor/pageBlockTitle/README.md) , [`pageBlockSubtitle`](../../constructor/pageBlockSubtitle/README.md) , [`pageBlockAuthorDate`](../../constructor/pageBlockAuthorDate/README.md) , [`pageBlockHeader`](../../constructor/pageBlockHeader/README.md) , [`pageBlockSubheader`](../../constructor/pageBlockSubheader/README.md) , [`pageBlockParagraph`](../../constructor/pageBlockParagraph/README.md) , [`pageBlockPreformatted`](../../constructor/pageBlockPreformatted/README.md) , [`pageBlockFooter`](../../constructor/pageBlockFooter/README.md) , [`pageBlockDivider`](../../constructor/pageBlockDivider/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockPullquote`](../../constructor/pageBlockPullquote/README.md) , [`pageBlockPhoto`](../../constructor/pageBlockPhoto/README.md) , [`pageBlockVideo`](../../constructor/pageBlockVideo/README.md) , [`pageBlockCover`](../../constructor/pageBlockCover/README.md) , [`pageBlockEmbed`](../../constructor/pageBlockEmbed/README.md) , [`pageBlockEmbedPost`](../../constructor/pageBlockEmbedPost/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) , [`pageBlockSlideshow`](../../constructor/pageBlockSlideshow/README.md) , [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockKicker`](../../constructor/pageBlockKicker/README.md) , [`pageBlockTable`](../../constructor/pageBlockTable/README.md) , [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md) , [`pageBlockRelatedArticles`](../../constructor/pageBlockRelatedArticles/README.md) , [`pageBlockMap`](../../constructor/pageBlockMap/README.md) , [`pageBlockHeading1`](../../constructor/pageBlockHeading1/README.md) , [`pageBlockHeading2`](../../constructor/pageBlockHeading2/README.md) , [`pageBlockHeading3`](../../constructor/pageBlockHeading3/README.md) , [`pageBlockHeading4`](../../constructor/pageBlockHeading4/README.md) , [`pageBlockHeading5`](../../constructor/pageBlockHeading5/README.md) , [`pageBlockHeading6`](../../constructor/pageBlockHeading6/README.md) , [`pageBlockMath`](../../constructor/pageBlockMath/README.md) , [`pageBlockThinking`](../../constructor/pageBlockThinking/README.md) , [`inputPageBlockMap`](../../constructor/inputPageBlockMap/README.md) , [`pageBlockBlockquoteBlocks`](../../constructor/pageBlockBlockquoteBlocks/README.md) , [`pageBlockButtonRow`](../../constructor/pageBlockButtonRow/README.md) , [`pageBlockDocument`](../../constructor/pageBlockDocument/README.md)

## Related

[`pageListOrderedItemBlocks`](../../constructor/pageListOrderedItemBlocks/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`pageListItemBlocks`](../../constructor/pageListItemBlocks/README.md) , [`pageListOrderedItemText`](../../constructor/pageListOrderedItemText/README.md) , [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md)

## Layer history

* [Layer 227](../../layer/227/README.md) : Changed
* [Layer 88](../../layer/88/README.md) : Added
