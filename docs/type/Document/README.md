[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Document

# Document

A document

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Document/](https://tl.liveproto.dev/type/Document/)
* Telegram docs : [core.telegram.org/type/Document](https://core.telegram.org/type/Document)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`documentEmpty`](../../constructor/documentEmpty/README.md) | `#36f8c871` | Empty constructor, document doesn't exist |
| [`document`](../../constructor/document/README.md) | `#8fd4c4d8` | Document |

## Signature

```tl
documentEmpty#36f8c871 id:long = Document;
document#8fd4c4d8 flags:# id:long access_hash:long file_reference:bytes date:int mime_type:string size:long thumbs:flags.0?Vector<PhotoSize> video_thumbs:flags.1?Vector<VideoSize> dc_id:int attributes:Vector<DocumentAttribute> = Document;
```

## Used by

### Returned by 4

[`account.uploadRingtone`](../../method/account.uploadRingtone/README.md) , [`account.uploadTheme`](../../method/account.uploadTheme/README.md) , [`messages.getCustomEmojiDocuments`](../../method/messages.getCustomEmojiDocuments/README.md) , [`messages.getDocumentByHash`](../../method/messages.getDocumentByHash/README.md)

### Contained in 39

[`account.savedRingtoneConverted`](../../constructor/account.savedRingtoneConverted/README.md) , [`account.savedRingtones`](../../constructor/account.savedRingtones/README.md) , [`attachMenuBotIcon`](../../constructor/attachMenuBotIcon/README.md) , [`availableReaction`](../../constructor/availableReaction/README.md) , [`botApp`](../../constructor/botApp/README.md) , [`botInfo`](../../constructor/botInfo/README.md) , [`botInlineMediaResult`](../../constructor/botInlineMediaResult/README.md) , [`businessIntro`](../../constructor/businessIntro/README.md) , [`game`](../../constructor/game/README.md) , [`help.appUpdate`](../../constructor/help.appUpdate/README.md) , [`help.premiumPromo`](../../constructor/help.premiumPromo/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messages.availableEffects`](../../constructor/messages.availableEffects/README.md) , [`messages.favedStickers`](../../constructor/messages.favedStickers/README.md) , [`messages.foundStickers`](../../constructor/messages.foundStickers/README.md) , [`messages.recentStickers`](../../constructor/messages.recentStickers/README.md) , [`messages.savedGifs`](../../constructor/messages.savedGifs/README.md) , [`messages.stickers`](../../constructor/messages.stickers/README.md) , [`messages.stickerSet`](../../constructor/messages.stickerSet/README.md) , [`page`](../../constructor/page/README.md) , [`richMessage`](../../constructor/richMessage/README.md) , [`starGift`](../../constructor/starGift/README.md) , [`starGiftAttributeModel`](../../constructor/starGiftAttributeModel/README.md) , [`starGiftAttributePattern`](../../constructor/starGiftAttributePattern/README.md) , [`starGiftCollection`](../../constructor/starGiftCollection/README.md) , [`stickerSetCovered`](../../constructor/stickerSetCovered/README.md) , [`stickerSetFullCovered`](../../constructor/stickerSetFullCovered/README.md) , [`stickerSetMultiCovered`](../../constructor/stickerSetMultiCovered/README.md) , [`storyAlbum`](../../constructor/storyAlbum/README.md) , [`storyItem`](../../constructor/storyItem/README.md) , [`theme`](../../constructor/theme/README.md) , [`userFull`](../../constructor/userFull/README.md) , [`users.savedMusic`](../../constructor/users.savedMusic/README.md) , [`wallPaper`](../../constructor/wallPaper/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`webPageAttributeStarGiftCollection`](../../constructor/webPageAttributeStarGiftCollection/README.md) , [`webPageAttributeStickerSet`](../../constructor/webPageAttributeStickerSet/README.md) , [`webPageAttributeTheme`](../../constructor/webPageAttributeTheme/README.md)

## Layer history

* [Layer 10](../../layer/10/README.md) : Added
