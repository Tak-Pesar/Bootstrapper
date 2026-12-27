[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PageBlock

# PageBlock

Represents an instant view page element

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PageBlock/](https://tl.liveproto.dev/type/PageBlock/)
* Telegram docs : [core.telegram.org/type/PageBlock](https://core.telegram.org/type/PageBlock)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`pageBlockUnsupported`](../../constructor/pageBlockUnsupported/README.md) | `#13567e8a` | Unsupported IV element |
| [`pageBlockTitle`](../../constructor/pageBlockTitle/README.md) | `#70abc3fd` | Title |
| [`pageBlockSubtitle`](../../constructor/pageBlockSubtitle/README.md) | `#8ffa9a1f` | Subtitle |
| [`pageBlockAuthorDate`](../../constructor/pageBlockAuthorDate/README.md) | `#baafe5e0` | Author and date of creation of article |
| [`pageBlockHeader`](../../constructor/pageBlockHeader/README.md) | `#bfd064ec` | Page header |
| [`pageBlockSubheader`](../../constructor/pageBlockSubheader/README.md) | `#f12bb6e1` | Subheader |
| [`pageBlockParagraph`](../../constructor/pageBlockParagraph/README.md) | `#467a0766` | A paragraph |
| [`pageBlockPreformatted`](../../constructor/pageBlockPreformatted/README.md) | `#c070d93e` | Preformatted (\<pre\> text) |
| [`pageBlockFooter`](../../constructor/pageBlockFooter/README.md) | `#48870999` | Page footer |
| [`pageBlockDivider`](../../constructor/pageBlockDivider/README.md) | `#db20b188` | An empty block separating a page |
| [`pageBlockAnchor`](../../constructor/pageBlockAnchor/README.md) | `#ce0d37b0` | Link to section within the page itself (like \<a href="\#target"\>anchor\</a\>) |
| [`pageBlockList`](../../constructor/pageBlockList/README.md) | `#e4e88011` | Unordered list of IV blocks |
| [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) | `#66d1670b` | Quote (equivalent to the HTML \<blockquote\>) |
| [`pageBlockPullquote`](../../constructor/pageBlockPullquote/README.md) | `#4f4456d3` | Pullquote |
| [`pageBlockPhoto`](../../constructor/pageBlockPhoto/README.md) | `#1759c560` | A photo |
| [`pageBlockVideo`](../../constructor/pageBlockVideo/README.md) | `#7c8fe7b6` | Video |
| [`pageBlockCover`](../../constructor/pageBlockCover/README.md) | `#39f23300` | A page cover |
| [`pageBlockEmbed`](../../constructor/pageBlockEmbed/README.md) | `#a8718dc5` | An embedded webpage |
| [`pageBlockEmbedPost`](../../constructor/pageBlockEmbedPost/README.md) | `#f259a80b` | An embedded post |
| [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) | `#65a0fa4d` | Collage of media |
| [`pageBlockSlideshow`](../../constructor/pageBlockSlideshow/README.md) | `#031f9590` | Slideshow |
| [`pageBlockChannel`](../../constructor/pageBlockChannel/README.md) | `#ef1751b5` | Reference to a telegram channel |
| [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) | `#804361ea` | Audio |
| [`pageBlockKicker`](../../constructor/pageBlockKicker/README.md) | `#1e148390` | Kicker |
| [`pageBlockTable`](../../constructor/pageBlockTable/README.md) | `#bf4dea82` | Table |
| [`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md) | `#1fd6f6c1` | Ordered list of IV blocks |
| [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md) | `#76768bed` | A collapsible details block |
| [`pageBlockRelatedArticles`](../../constructor/pageBlockRelatedArticles/README.md) | `#16115a96` | Related articles |
| [`pageBlockMap`](../../constructor/pageBlockMap/README.md) | `#a44f3ef6` | A map |
| [`pageBlockHeading1`](../../constructor/pageBlockHeading1/README.md) | `#baff072f` |  |
| [`pageBlockHeading2`](../../constructor/pageBlockHeading2/README.md) | `#096b2aec` |  |
| [`pageBlockHeading3`](../../constructor/pageBlockHeading3/README.md) | `#67e731ad` |  |
| [`pageBlockHeading4`](../../constructor/pageBlockHeading4/README.md) | `#b532772b` |  |
| [`pageBlockHeading5`](../../constructor/pageBlockHeading5/README.md) | `#dbbe6c6a` |  |
| [`pageBlockHeading6`](../../constructor/pageBlockHeading6/README.md) | `#682a41a9` |  |
| [`pageBlockMath`](../../constructor/pageBlockMath/README.md) | `#59080c20` |  |
| [`pageBlockThinking`](../../constructor/pageBlockThinking/README.md) | `#3c29a3e2` |  |
| [`inputPageBlockMap`](../../constructor/inputPageBlockMap/README.md) | `#574b617f` |  |
| [`pageBlockBlockquoteBlocks`](../../constructor/pageBlockBlockquoteBlocks/README.md) | `#0e6e47c4` |  |
| [`pageBlockButtonRow`](../../constructor/pageBlockButtonRow/README.md) | `#6d640318` |  |
| [`pageBlockDocument`](../../constructor/pageBlockDocument/README.md) | `#38fa3ba3` |  |

## Signature

```tl
pageBlockUnsupported#13567e8a = PageBlock;
pageBlockTitle#70abc3fd text:RichText = PageBlock;
pageBlockSubtitle#8ffa9a1f text:RichText = PageBlock;
pageBlockAuthorDate#baafe5e0 author:RichText published_date:int = PageBlock;
pageBlockHeader#bfd064ec text:RichText = PageBlock;
pageBlockSubheader#f12bb6e1 text:RichText = PageBlock;
pageBlockParagraph#467a0766 text:RichText = PageBlock;
pageBlockPreformatted#c070d93e text:RichText language:string = PageBlock;
pageBlockFooter#48870999 text:RichText = PageBlock;
pageBlockDivider#db20b188 = PageBlock;
pageBlockAnchor#ce0d37b0 name:string = PageBlock;
pageBlockList#e4e88011 items:Vector<PageListItem> = PageBlock;
pageBlockBlockquote#66d1670b flags:# collapsed:flags.0?true text:RichText caption:RichText = PageBlock;
pageBlockPullquote#4f4456d3 text:RichText caption:RichText = PageBlock;
pageBlockPhoto#1759c560 flags:# spoiler:flags.1?true photo_id:long caption:PageCaption url:flags.0?string webpage_id:flags.0?long = PageBlock;
pageBlockVideo#7c8fe7b6 flags:# autoplay:flags.0?true loop:flags.1?true spoiler:flags.2?true video_id:long caption:PageCaption = PageBlock;
pageBlockCover#39f23300 cover:PageBlock = PageBlock;
pageBlockEmbed#a8718dc5 flags:# full_width:flags.0?true allow_scrolling:flags.3?true url:flags.1?string html:flags.2?string poster_photo_id:flags.4?long w:flags.5?int h:flags.5?int caption:PageCaption = PageBlock;
pageBlockEmbedPost#f259a80b url:string webpage_id:long author_photo_id:long author:string date:int blocks:Vector<PageBlock> caption:PageCaption = PageBlock;
pageBlockCollage#65a0fa4d items:Vector<PageBlock> caption:PageCaption = PageBlock;
pageBlockSlideshow#31f9590 items:Vector<PageBlock> caption:PageCaption = PageBlock;
pageBlockChannel#ef1751b5 channel:Chat = PageBlock;
pageBlockAudio#804361ea audio_id:long caption:PageCaption = PageBlock;
pageBlockKicker#1e148390 text:RichText = PageBlock;
pageBlockTable#bf4dea82 flags:# bordered:flags.0?true striped:flags.1?true compact:flags.2?true title:RichText rows:Vector<PageTableRow> = PageBlock;
pageBlockOrderedList#1fd6f6c1 flags:# reversed:flags.2?true items:Vector<PageListOrderedItem> start:flags.0?int type:flags.1?string = PageBlock;
pageBlockDetails#76768bed flags:# open:flags.0?true blocks:Vector<PageBlock> title:RichText = PageBlock;
pageBlockRelatedArticles#16115a96 title:RichText articles:Vector<PageRelatedArticle> = PageBlock;
pageBlockMap#a44f3ef6 geo:GeoPoint zoom:int w:int h:int caption:PageCaption = PageBlock;
pageBlockHeading1#baff072f text:RichText = PageBlock;
pageBlockHeading2#96b2aec text:RichText = PageBlock;
pageBlockHeading3#67e731ad text:RichText = PageBlock;
pageBlockHeading4#b532772b text:RichText = PageBlock;
pageBlockHeading5#dbbe6c6a text:RichText = PageBlock;
pageBlockHeading6#682a41a9 text:RichText = PageBlock;
pageBlockMath#59080c20 source:string = PageBlock;
pageBlockThinking#3c29a3e2 text:RichText = PageBlock;
inputPageBlockMap#574b617f geo:InputGeoPoint zoom:int w:int h:int caption:PageCaption = PageBlock;
pageBlockBlockquoteBlocks#e6e47c4 blocks:Vector<PageBlock> caption:RichText = PageBlock;
pageBlockButtonRow#6d640318 flags:# align_left:flags.0?true align_center:flags.1?true align_right:flags.2?true buttons:Vector<PageButton> = PageBlock;
pageBlockDocument#38fa3ba3 document_id:long caption:PageCaption = PageBlock;
```

## Used by

### Contained in 11

[`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`page`](../../constructor/page/README.md) , [`pageBlockBlockquoteBlocks`](../../constructor/pageBlockBlockquoteBlocks/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) , [`pageBlockCover`](../../constructor/pageBlockCover/README.md) , [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md) , [`pageBlockEmbedPost`](../../constructor/pageBlockEmbedPost/README.md) , [`pageBlockSlideshow`](../../constructor/pageBlockSlideshow/README.md) , [`pageListItemBlocks`](../../constructor/pageListItemBlocks/README.md) , [`pageListOrderedItemBlocks`](../../constructor/pageListOrderedItemBlocks/README.md) , [`richMessage`](../../constructor/richMessage/README.md)

## Layer history

* [Layer 59](../../layer/59/README.md) : Added
