[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputDocument

# InputDocument

Defines a document for subsequent interaction

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputDocument/](https://tl.liveproto.dev/type/InputDocument/)
* Telegram docs : [core.telegram.org/type/InputDocument](https://core.telegram.org/type/InputDocument)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputDocumentEmpty`](../../constructor/inputDocumentEmpty/README.md) | `#72f0eaae` | Empty constructor |
| [`inputDocument`](../../constructor/inputDocument/README.md) | `#1abfb575` | Defines a document for subsequent interaction |

## Signature

```tl
inputDocumentEmpty#72f0eaae = InputDocument;
inputDocument#1abfb575 id:long access_hash:long file_reference:bytes = InputDocument;
```

## Used by

### Accepted by 17

[`account.createTheme`](../../method/account.createTheme/README.md) , [`account.saveMusic`](../../method/account.saveMusic/README.md) , [`account.saveRingtone`](../../method/account.saveRingtone/README.md) , [`account.updateTheme`](../../method/account.updateTheme/README.md) , [`messages.faveSticker`](../../method/messages.faveSticker/README.md) , [`messages.reportMusicListen`](../../method/messages.reportMusicListen/README.md) , [`messages.saveGif`](../../method/messages.saveGif/README.md) , [`messages.saveRecentSticker`](../../method/messages.saveRecentSticker/README.md) , [`stickers.changeSticker`](../../method/stickers.changeSticker/README.md) , [`stickers.changeStickerPosition`](../../method/stickers.changeStickerPosition/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md) , [`stickers.removeStickerFromSet`](../../method/stickers.removeStickerFromSet/README.md) , [`stickers.replaceSticker`](../../method/stickers.replaceSticker/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md) , [`users.getSavedMusicByID`](../../method/users.getSavedMusicByID/README.md)

### Contained in 12

[`inputBotInlineResultDocument`](../../constructor/inputBotInlineResultDocument/README.md) , [`inputBusinessIntro`](../../constructor/inputBusinessIntro/README.md) , [`inputFileStoryDocument`](../../constructor/inputFileStoryDocument/README.md) , [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) , [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) , [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) , [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) , [`inputRichFileDocument`](../../constructor/inputRichFileDocument/README.md) , [`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`inputStickeredMediaDocument`](../../constructor/inputStickeredMediaDocument/README.md) , [`inputStickerSetItem`](../../constructor/inputStickerSetItem/README.md) , [`inputWebFileAudioAlbumThumbLocation`](../../constructor/inputWebFileAudioAlbumThumbLocation/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
