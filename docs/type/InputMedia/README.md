[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputMedia

# InputMedia

Defines media content of a message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputMedia/](https://tl.liveproto.dev/type/InputMedia/)
* Telegram docs : [core.telegram.org/type/InputMedia](https://core.telegram.org/type/InputMedia)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputMediaEmpty`](../../constructor/inputMediaEmpty/README.md) | `#9664f57f` | Empty media content of a message |
| [`inputMediaUploadedPhoto`](../../constructor/inputMediaUploadedPhoto/README.md) | `#7d8375da` | Photo |
| [`inputMediaPhoto`](../../constructor/inputMediaPhoto/README.md) | `#e3af4434` | Forwarded photo |
| [`inputMediaGeoPoint`](../../constructor/inputMediaGeoPoint/README.md) | `#f9c44144` | Map |
| [`inputMediaContact`](../../constructor/inputMediaContact/README.md) | `#f8ab7dfb` | Phone book contact |
| [`inputMediaUploadedDocument`](../../constructor/inputMediaUploadedDocument/README.md) | `#037c9330` | New document |
| [`inputMediaDocument`](../../constructor/inputMediaDocument/README.md) | `#a8763ab5` | Forwarded document |
| [`inputMediaVenue`](../../constructor/inputMediaVenue/README.md) | `#c13d1c11` | Can be used to send a venue geolocation |
| [`inputMediaPhotoExternal`](../../constructor/inputMediaPhotoExternal/README.md) | `#e5bbfe1a` | New photo that will be uploaded by the server using the specified URL |
| [`inputMediaDocumentExternal`](../../constructor/inputMediaDocumentExternal/README.md) | `#779600f9` | Document that will be downloaded by the telegram servers |
| [`inputMediaGame`](../../constructor/inputMediaGame/README.md) | `#d33f43f3` | A game |
| [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) | `#405fef0d` | Generated invoice of a bot payment |
| [`inputMediaGeoLive`](../../constructor/inputMediaGeoLive/README.md) | `#971fa843` | Live geolocation |
| [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) | `#883a4108` | A poll |
| [`inputMediaDice`](../../constructor/inputMediaDice/README.md) | `#e66fbf7b` | Send a dice-based animated sticker |
| [`inputMediaStory`](../../constructor/inputMediaStory/README.md) | `#89fdd778` | Forwarded story |
| [`inputMediaWebPage`](../../constructor/inputMediaWebPage/README.md) | `#c21b8849` | Specifies options that will be used to generate the link preview for the caption, or even a standalone link preview without an attached message |
| [`inputMediaPaidMedia`](../../constructor/inputMediaPaidMedia/README.md) | `#c4103386` | Paid media, see here for more info |
| [`inputMediaTodo`](../../constructor/inputMediaTodo/README.md) | `#9fc55fde` | Creates a todo list |
| [`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) | `#f3a9244a` | Dice game media |
| [`inputMediaWidget`](../../constructor/inputMediaWidget/README.md) | `#44f6c04e` |  |
| [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md) | `#7c855cb5` |  |

## Signature

```tl
inputMediaEmpty#9664f57f = InputMedia;
inputMediaUploadedPhoto#7d8375da flags:# spoiler:flags.2?true live_photo:flags.3?true file:InputFile stickers:flags.0?Vector<InputDocument> ttl_seconds:flags.1?int video:flags.3?InputDocument = InputMedia;
inputMediaPhoto#e3af4434 flags:# spoiler:flags.1?true live_photo:flags.2?true id:InputPhoto ttl_seconds:flags.0?int video:flags.2?InputDocument = InputMedia;
inputMediaGeoPoint#f9c44144 geo_point:InputGeoPoint = InputMedia;
inputMediaContact#f8ab7dfb phone_number:string first_name:string last_name:string vcard:string = InputMedia;
inputMediaUploadedDocument#37c9330 flags:# nosound_video:flags.3?true force_file:flags.4?true spoiler:flags.5?true file:InputFile thumb:flags.2?InputFile mime_type:string attributes:Vector<DocumentAttribute> stickers:flags.0?Vector<InputDocument> video_cover:flags.6?InputPhoto video_timestamp:flags.7?int ttl_seconds:flags.1?int = InputMedia;
inputMediaDocument#a8763ab5 flags:# spoiler:flags.2?true id:InputDocument video_cover:flags.3?InputPhoto video_timestamp:flags.4?int ttl_seconds:flags.0?int query:flags.1?string = InputMedia;
inputMediaVenue#c13d1c11 geo_point:InputGeoPoint title:string address:string provider:string venue_id:string venue_type:string = InputMedia;
inputMediaPhotoExternal#e5bbfe1a flags:# spoiler:flags.1?true url:string ttl_seconds:flags.0?int = InputMedia;
inputMediaDocumentExternal#779600f9 flags:# spoiler:flags.1?true url:string ttl_seconds:flags.0?int video_cover:flags.2?InputPhoto video_timestamp:flags.3?int = InputMedia;
inputMediaGame#d33f43f3 id:InputGame = InputMedia;
inputMediaInvoice#405fef0d flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:flags.3?string provider_data:DataJSON start_param:flags.1?string extended_media:flags.2?InputMedia = InputMedia;
inputMediaGeoLive#971fa843 flags:# stopped:flags.0?true geo_point:InputGeoPoint heading:flags.2?int period:flags.1?int proximity_notification_radius:flags.3?int = InputMedia;
inputMediaPoll#883a4108 flags:# poll:Poll correct_answers:flags.0?Vector<int> attached_media:flags.3?InputMedia solution:flags.1?string solution_entities:flags.1?Vector<MessageEntity> solution_media:flags.2?InputMedia = InputMedia;
inputMediaDice#e66fbf7b emoticon:string = InputMedia;
inputMediaStory#89fdd778 peer:InputPeer id:int = InputMedia;
inputMediaWebPage#c21b8849 flags:# force_large_media:flags.0?true force_small_media:flags.1?true optional:flags.2?true url:string = InputMedia;
inputMediaPaidMedia#c4103386 flags:# stars_amount:long extended_media:Vector<InputMedia> payload:flags.0?string = InputMedia;
inputMediaTodo#9fc55fde todo:TodoList = InputMedia;
inputMediaStakeDice#f3a9244a game_hash:string ton_amount:long client_seed:bytes = InputMedia;
inputMediaWidget#44f6c04e flags:# allow_queries:flags.0?true shared_widget:flags.1?true width:int height:int html:string public_data:flags.2?string chat_data:flags.3?string = InputMedia;
inputMediaWidgetId#7c855cb5 flags:# widget_id:long chat_data:flags.0?string = InputMedia;
```

## Used by

### Accepted by 15

[`bots.addPreviewMedia`](../../method/bots.addPreviewMedia/README.md) , [`bots.deletePreviewMedia`](../../method/bots.deletePreviewMedia/README.md) , [`bots.editPreviewMedia`](../../method/bots.editPreviewMedia/README.md) , [`bots.reorderPreviewMedias`](../../method/bots.reorderPreviewMedias/README.md) , [`ephemeral.editMessage`](../../method/ephemeral.editMessage/README.md) , [`ephemeral.sendMessage`](../../method/ephemeral.sendMessage/README.md) , [`messages.editInlineBotMessage`](../../method/messages.editInlineBotMessage/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.saveDraft`](../../method/messages.saveDraft/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.uploadImportedMedia`](../../method/messages.uploadImportedMedia/README.md) , [`messages.uploadMedia`](../../method/messages.uploadMedia/README.md) , [`payments.exportInvoice`](../../method/payments.exportInvoice/README.md) , [`stories.editStory`](../../method/stories.editStory/README.md) , [`stories.sendStory`](../../method/stories.sendStory/README.md)

### Contained in 6

[`draftMessage`](../../constructor/draftMessage/README.md) , [`inputMediaInvoice`](../../constructor/inputMediaInvoice/README.md) , [`inputMediaPaidMedia`](../../constructor/inputMediaPaidMedia/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputPollAnswer`](../../constructor/inputPollAnswer/README.md) , [`inputSingleMedia`](../../constructor/inputSingleMedia/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
