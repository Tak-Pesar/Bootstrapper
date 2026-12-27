[Overview](../../README.md) / [Layers](../../layers.md) / Layer 59

# Layer 59

Compared with layer 58

* Date : 2016-12-30
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/7bb3b4d807dc10ef2083d6a89ba0eb10095402b9/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 58](../../layer/58/README.md)
* Next : [Layer 60](../../layer/60/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/59/](https://tl.liveproto.dev/layer/59/)

## Methods `+1`

### Added 1

```diff
+ messages.getWebPage#61203e2 id:long hash:int = WebPage;
```

[`messages.getWebPage`](../../method/messages.getWebPage/README.md)

## Constructors `+34 ~2`

### Added 34

```diff
+ embedPostPhoto#e31ee77 photo_id:long = EmbedPostMedia;
+ embedPostVideo#a07f2d66 video_id:long = EmbedPostMedia;
+ pageBlockAuthorDate#3d5b64f2 author:string published_date:int = PageBlock;
+ pageBlockBlockquote#263d7c26 text:RichText caption:RichText = PageBlock;
+ pageBlockCover#39f23300 cover:PageBlock = PageBlock;
+ pageBlockDivider#db20b188 = PageBlock;
+ pageBlockEmbed#36b0816 url:string w:int h:int caption:RichText = PageBlock;
+ pageBlockEmbedPost#7ff81db7 flags:# author:string date:int caption:RichText url:string webpage_id:long text:flags.1?RichText medias:flags.2?Vector<EmbedPostMedia> author_photo_id:flags.3?long = PageBlock;
+ pageBlockFooter#48870999 text:RichText = PageBlock;
+ pageBlockHeader#bfd064ec text:RichText = PageBlock;
+ pageBlockList#3a58c7f4 ordered:Bool items:Vector<RichText> = PageBlock;
+ pageBlockParagraph#467a0766 text:RichText = PageBlock;
+ pageBlockPhoto#e9c69982 photo_id:long caption:RichText = PageBlock;
+ pageBlockPreformatted#c070d93e text:RichText language:string = PageBlock;
+ pageBlockPullquote#4f4456d3 text:RichText caption:RichText = PageBlock;
+ pageBlockSlideshow#130c8963 items:Vector<PageBlock> caption:RichText = PageBlock;
+ pageBlockSubheader#f12bb6e1 text:RichText = PageBlock;
+ pageBlockSubtitle#8ffa9a1f text:RichText = PageBlock;
+ pageBlockTitle#70abc3fd text:RichText = PageBlock;
+ pageBlockVideo#d9d71866 flags:# autoplay:flags.1?true loop:flags.2?true video_id:long caption:RichText = PageBlock;
+ pageFull#d7a19d69 blocks:Vector<PageBlock> photos:Vector<Photo> videos:Vector<Document> = Page;
+ pagePart#8dee6c44 blocks:Vector<PageBlock> photos:Vector<Photo> videos:Vector<Document> = Page;
+ sendMessageGamePlayAction#dd6a8f48 = SendMessageAction;
+ textBold#6724abc4 text:RichText = RichText;
+ textConcat#7e6260d7 texts:Vector<RichText> = RichText;
+ textEmail#de5a0dd6 text:RichText email:string = RichText;
+ textEmpty#dc3d824f = RichText;
+ textFixed#6c3f19b9 text:RichText = RichText;
+ textItalic#d912a59c text:RichText = RichText;
+ textPlain#744694e0 text:string = RichText;
+ textStrike#9bf8bb95 text:RichText = RichText;
+ textUnderline#c12622c4 text:RichText = RichText;
+ textUrl#3c2884c1 text:RichText url:string webpage_id:long = RichText;
+ webPageNotModified#85849473 = WebPage;
```

[`pageBlockAuthorDate`](../../constructor/pageBlockAuthorDate/README.md) , [`pageBlockBlockquote`](../../constructor/pageBlockBlockquote/README.md) , [`pageBlockCover`](../../constructor/pageBlockCover/README.md) , [`pageBlockDivider`](../../constructor/pageBlockDivider/README.md) , [`pageBlockEmbed`](../../constructor/pageBlockEmbed/README.md) , [`pageBlockEmbedPost`](../../constructor/pageBlockEmbedPost/README.md) , [`pageBlockFooter`](../../constructor/pageBlockFooter/README.md) , [`pageBlockHeader`](../../constructor/pageBlockHeader/README.md) , [`pageBlockList`](../../constructor/pageBlockList/README.md) , [`pageBlockParagraph`](../../constructor/pageBlockParagraph/README.md) , [`pageBlockPhoto`](../../constructor/pageBlockPhoto/README.md) , [`pageBlockPreformatted`](../../constructor/pageBlockPreformatted/README.md) , [`pageBlockPullquote`](../../constructor/pageBlockPullquote/README.md) , [`pageBlockSlideshow`](../../constructor/pageBlockSlideshow/README.md) , [`pageBlockSubheader`](../../constructor/pageBlockSubheader/README.md) , [`pageBlockSubtitle`](../../constructor/pageBlockSubtitle/README.md) , [`pageBlockTitle`](../../constructor/pageBlockTitle/README.md) , [`pageBlockVideo`](../../constructor/pageBlockVideo/README.md) , [`sendMessageGamePlayAction`](../../constructor/sendMessageGamePlayAction/README.md) , [`textBold`](../../constructor/textBold/README.md) , [`textConcat`](../../constructor/textConcat/README.md) , [`textEmail`](../../constructor/textEmail/README.md) , [`textEmpty`](../../constructor/textEmpty/README.md) , [`textFixed`](../../constructor/textFixed/README.md) , [`textItalic`](../../constructor/textItalic/README.md) , [`textPlain`](../../constructor/textPlain/README.md) , [`textStrike`](../../constructor/textStrike/README.md) , [`textUnderline`](../../constructor/textUnderline/README.md) , [`textUrl`](../../constructor/textUrl/README.md) , [`webPageNotModified`](../../constructor/webPageNotModified/README.md)

### Changed 2

```diff
- userFull#f220f3f flags:# blocked:flags.0?true phone_calls_available:flags.4?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo common_chats_count:int = UserFull;
+ userFull#f220f3f flags:# blocked:flags.0?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo common_chats_count:int = UserFull;
- webPage#ca820ed7 flags:# id:long url:string display_url:string type:flags.0?string site_name:flags.1?string title:flags.2?string description:flags.3?string photo:flags.4?Photo embed_url:flags.5?string embed_type:flags.5?string embed_width:flags.6?int embed_height:flags.6?int duration:flags.7?int author:flags.8?string document:flags.9?Document = WebPage;
+ webPage#5f07b4bc flags:# id:long url:string display_url:string hash:int type:flags.0?string site_name:flags.1?string title:flags.2?string description:flags.3?string photo:flags.4?Photo embed_url:flags.5?string embed_type:flags.5?string embed_width:flags.6?int embed_height:flags.6?int duration:flags.7?int author:flags.8?string document:flags.9?Document cached_page:flags.10?Page = WebPage;
```

[`userFull`](../../constructor/userFull/README.md) , [`webPage`](../../constructor/webPage/README.md)

## Types `+4`

### Added 4

`EmbedPostMedia`

[`Page`](../../type/Page/README.md) , [`PageBlock`](../../type/PageBlock/README.md) , [`RichText`](../../type/RichText/README.md)
