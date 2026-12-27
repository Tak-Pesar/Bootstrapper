[Overview](../../README.md) / [Layers](../../layers.md) / Layer 88

# Layer 88

Compared with layer 87

* Date : 2018-11-16
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/5174c002cfd6b5b5d3b9ba461520246583fd6068/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 87](../../layer/87/README.md)
* Next : [Layer 89](../../layer/89/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/88/](https://tl.liveproto.dev/layer/88/)

## Constructors `+22 ~10 -2`

### Added 22

```diff
+ inputPrivacyKeyPhoneP2P#db9e70d2 = InputPrivacyKey;
+ page#f199a0a8 flags:# part:flags.0?true rtl:flags.1?true blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = Page;
+ pageBlockDetails#76768bed flags:# open:flags.0?true blocks:Vector<PageBlock> title:RichText = PageBlock;
+ pageBlockKicker#1e148390 text:RichText = PageBlock;
+ pageBlockMap#a44f3ef6 geo:GeoPoint zoom:int w:int h:int caption:PageCaption = PageBlock;
+ pageBlockOrderedList#9a8ae1e1 items:Vector<PageListOrderedItem> = PageBlock;
+ pageBlockRelatedArticles#16115a96 title:RichText articles:Vector<PageRelatedArticle> = PageBlock;
+ pageBlockTable#bf4dea82 flags:# bordered:flags.0?true striped:flags.1?true title:RichText rows:Vector<PageTableRow> = PageBlock;
+ pageCaption#6f747657 text:RichText credit:RichText = PageCaption;
+ pageListItemBlocks#25e073fc blocks:Vector<PageBlock> = PageListItem;
+ pageListItemText#b92fb6cd text:RichText = PageListItem;
+ pageListOrderedItemBlocks#98dd8936 num:string blocks:Vector<PageBlock> = PageListOrderedItem;
+ pageListOrderedItemText#5e068047 num:string text:RichText = PageListOrderedItem;
+ pageRelatedArticle#f186f93c flags:# url:string webpage_id:long title:flags.0?string description:flags.1?string photo_id:flags.2?long = PageRelatedArticle;
+ pageTableCell#34566b6a flags:# header:flags.0?true align_center:flags.3?true align_right:flags.4?true valign_middle:flags.5?true valign_bottom:flags.6?true text:flags.7?RichText colspan:flags.1?int rowspan:flags.2?int = PageTableCell;
+ pageTableRow#e0c0c5e5 cells:Vector<PageTableCell> = PageTableRow;
+ privacyKeyPhoneP2P#39491cc8 = PrivacyKey;
+ textImage#81ccf4f document_id:long w:int h:int = RichText;
+ textMarked#34b8621 text:RichText = RichText;
+ textPhone#1ccb966a text:RichText phone:string = RichText;
+ textSubscript#ed6a8504 text:RichText = RichText;
+ textSuperscript#c7fb5e01 text:RichText = RichText;
```

[`inputPrivacyKeyPhoneP2P`](../../constructor/inputPrivacyKeyPhoneP2P/README.md) , [`page`](../../constructor/page/README.md) , [`pageBlockDetails`](../../constructor/pageBlockDetails/README.md) , [`pageBlockKicker`](../../constructor/pageBlockKicker/README.md) , [`pageBlockMap`](../../constructor/pageBlockMap/README.md) , [`pageBlockOrderedList`](../../constructor/pageBlockOrderedList/README.md) , [`pageBlockRelatedArticles`](../../constructor/pageBlockRelatedArticles/README.md) , [`pageBlockTable`](../../constructor/pageBlockTable/README.md) , [`pageCaption`](../../constructor/pageCaption/README.md) , [`pageListItemBlocks`](../../constructor/pageListItemBlocks/README.md) , [`pageListItemText`](../../constructor/pageListItemText/README.md) , [`pageListOrderedItemBlocks`](../../constructor/pageListOrderedItemBlocks/README.md) , [`pageListOrderedItemText`](../../constructor/pageListOrderedItemText/README.md) , [`pageRelatedArticle`](../../constructor/pageRelatedArticle/README.md) , [`pageTableCell`](../../constructor/pageTableCell/README.md) , [`pageTableRow`](../../constructor/pageTableRow/README.md) , [`privacyKeyPhoneP2P`](../../constructor/privacyKeyPhoneP2P/README.md) , [`textImage`](../../constructor/textImage/README.md) , [`textMarked`](../../constructor/textMarked/README.md) , [`textPhone`](../../constructor/textPhone/README.md) , [`textSubscript`](../../constructor/textSubscript/README.md) , [`textSuperscript`](../../constructor/textSuperscript/README.md)

### Changed 10

```diff
- authorization#7bf2e6f6 hash:long flags:int device_model:string platform:string system_version:string api_id:int app_name:string app_version:string date_created:int date_active:int ip:string country:string region:string = Authorization;
+ authorization#ad01d61d flags:# current:flags.0?true official_app:flags.1?true password_pending:flags.2?true hash:long device_model:string platform:string system_version:string api_id:int app_name:string app_version:string date_created:int date_active:int ip:string country:string region:string = Authorization;
- pageBlockAudio#31b81a7f audio_id:long caption:RichText = PageBlock;
+ pageBlockAudio#804361ea audio_id:long caption:PageCaption = PageBlock;
- pageBlockCollage#8b31c4f items:Vector<PageBlock> caption:RichText = PageBlock;
+ pageBlockCollage#65a0fa4d items:Vector<PageBlock> caption:PageCaption = PageBlock;
- pageBlockEmbed#cde200d1 flags:# full_width:flags.0?true allow_scrolling:flags.3?true url:flags.1?string html:flags.2?string poster_photo_id:flags.4?long w:int h:int caption:RichText = PageBlock;
+ pageBlockEmbed#a8718dc5 flags:# full_width:flags.0?true allow_scrolling:flags.3?true url:flags.1?string html:flags.2?string poster_photo_id:flags.4?long w:flags.5?int h:flags.5?int caption:PageCaption = PageBlock;
- pageBlockEmbedPost#292c7be9 url:string webpage_id:long author_photo_id:long author:string date:int blocks:Vector<PageBlock> caption:RichText = PageBlock;
+ pageBlockEmbedPost#f259a80b url:string webpage_id:long author_photo_id:long author:string date:int blocks:Vector<PageBlock> caption:PageCaption = PageBlock;
- pageBlockList#3a58c7f4 ordered:Bool items:Vector<RichText> = PageBlock;
+ pageBlockList#e4e88011 items:Vector<PageListItem> = PageBlock;
- pageBlockPhoto#e9c69982 photo_id:long caption:RichText = PageBlock;
+ pageBlockPhoto#1759c560 flags:# photo_id:long caption:PageCaption url:flags.0?string webpage_id:flags.0?long = PageBlock;
- pageBlockSlideshow#130c8963 items:Vector<PageBlock> caption:RichText = PageBlock;
+ pageBlockSlideshow#31f9590 items:Vector<PageBlock> caption:PageCaption = PageBlock;
- pageBlockVideo#d9d71866 flags:# autoplay:flags.0?true loop:flags.1?true video_id:long caption:RichText = PageBlock;
+ pageBlockVideo#7c8fe7b6 flags:# autoplay:flags.0?true loop:flags.1?true video_id:long caption:PageCaption = PageBlock;
- phoneCall#ffe6ab67 id:long access_hash:long date:int admin_id:int participant_id:int g_a_or_b:bytes key_fingerprint:long protocol:PhoneCallProtocol connection:PhoneConnection alternative_connections:Vector<PhoneConnection> start_date:int = PhoneCall;
+ phoneCall#e6f9ddf3 flags:# p2p_allowed:flags.5?true id:long access_hash:long date:int admin_id:int participant_id:int g_a_or_b:bytes key_fingerprint:long protocol:PhoneCallProtocol connection:PhoneConnection alternative_connections:Vector<PhoneConnection> start_date:int = PhoneCall;
```

[`authorization`](../../constructor/authorization/README.md) , [`pageBlockAudio`](../../constructor/pageBlockAudio/README.md) , [`pageBlockCollage`](../../constructor/pageBlockCollage/README.md) , [`pageBlockEmbed`](../../constructor/pageBlockEmbed/README.md) , [`pageBlockEmbedPost`](../../constructor/pageBlockEmbedPost/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`pageBlockPhoto`](../../constructor/pageBlockPhoto/README.md) , [`pageBlockSlideshow`](../../constructor/pageBlockSlideshow/README.md) , [`pageBlockVideo`](../../constructor/pageBlockVideo/README.md) , [`phoneCall`](../../constructor/phoneCall/README.md)

### Removed 2

```diff
- pageFull#556ec7aa blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = Page;
- pagePart#8e3f9ebe blocks:Vector<PageBlock> photos:Vector<Photo> documents:Vector<Document> = Page;
```

## Types `+6`

### Added 6

[`PageCaption`](../../type/PageCaption/README.md) , [`PageListItem`](../../type/PageListItem/README.md) , [`PageListOrderedItem`](../../type/PageListOrderedItem/README.md) , [`PageRelatedArticle`](../../type/PageRelatedArticle/README.md) , [`PageTableCell`](../../type/PageTableCell/README.md) , [`PageTableRow`](../../type/PageTableRow/README.md)
