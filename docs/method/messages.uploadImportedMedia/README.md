[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / uploadImportedMedia

# messages.uploadImportedMedia

Upload a media file associated with an imported chat, click here for more info

```tl
messages.uploadImportedMedia#2a862092 peer:InputPeer import_id:long file_name:string media:InputMedia = MessageMedia;
```

* ID : `#2a862092`
* Schema : API , Layer 233
* Added : [Layer 123](../../layer/123/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.uploadImportedMedia/](https://tl.liveproto.dev/method/messages.uploadImportedMedia/)
* Telegram docs : [core.telegram.org/method/messages.uploadImportedMedia](https://core.telegram.org/method/messages.uploadImportedMedia)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The Telegram chat where the media will be imported |
| `import_id` | `long` | Required | Identifier of a history import session, returned by [messages.initHistoryImport](../../method/messages.initHistoryImport/README.md) |
| `file_name` | `string` | Required | File name |
| `media` | [`InputMedia`](../../type/InputMedia/README.md) | Required | Media metadata |

## Result

[`MessageMedia`](../../type/MessageMedia/README.md)

Constructors that can be returned : [`messageMediaEmpty`](../../constructor/messageMediaEmpty/README.md) , [`messageMediaPhoto`](../../constructor/messageMediaPhoto/README.md) , [`messageMediaGeo`](../../constructor/messageMediaGeo/README.md) , [`messageMediaContact`](../../constructor/messageMediaContact/README.md) , [`messageMediaUnsupported`](../../constructor/messageMediaUnsupported/README.md) , [`messageMediaDocument`](../../constructor/messageMediaDocument/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`messageMediaVenue`](../../constructor/messageMediaVenue/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`messageMediaInvoice`](../../constructor/messageMediaInvoice/README.md) , [`messageMediaGeoLive`](../../constructor/messageMediaGeoLive/README.md) , [`messageMediaPoll`](../../constructor/messageMediaPoll/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messageMediaStory`](../../constructor/messageMediaStory/README.md) , [`messageMediaGiveaway`](../../constructor/messageMediaGiveaway/README.md) , [`messageMediaGiveawayResults`](../../constructor/messageMediaGiveawayResults/README.md) , [`messageMediaPaidMedia`](../../constructor/messageMediaPaidMedia/README.md) , [`messageMediaToDo`](../../constructor/messageMediaToDo/README.md) , [`messageMediaVideoStream`](../../constructor/messageMediaVideoStream/README.md) , [`messageMediaWidget`](../../constructor/messageMediaWidget/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `IMPORT_ID_INVALID` | The specified import ID is invalid |
| 400 | `MEDIA_INVALID` | Media invalid |

## Related

[`messages.uploadMedia`](../../method/messages.uploadMedia/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.getExtendedMedia`](../../method/messages.getExtendedMedia/README.md) , [`messages.searchSentMedia`](../../method/messages.searchSentMedia/README.md) , [`messages.sendMultiMedia`](../../method/messages.sendMultiMedia/README.md)

## Layer history

* [Layer 123](../../layer/123/README.md) : Added
