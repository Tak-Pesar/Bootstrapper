[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / sendMessageTextDraftAction

# sendMessageTextDraftAction

Used by bots to implement live message streaming

```tl
sendMessageTextDraftAction#3630b85a flags:# can_stop:flags.0?true keep_on_stop:flags.1?true random_id:long text:TextWithEntities = SendMessageAction;
```

* ID : `#3630b85a`
* Schema : API , Layer 233
* Added : [Layer 216](../../layer/216/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/sendMessageTextDraftAction/](https://tl.liveproto.dev/constructor/sendMessageTextDraftAction/)
* Telegram docs : [core.telegram.org/constructor/sendMessageTextDraftAction](https://core.telegram.org/constructor/sendMessageTextDraftAction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `can_stop` | `true` | Flag `flags.0` |  |
| `keep_on_stop` | `true` | Flag `flags.1` |  |
| `random_id` | `long` | Required | Live draft ID: used by graphical clients to slightly change the rendering behavior, see here for more info. See here for more info on random ID deduplication and [updateMessageID](../../constructor/updateMessageID/README.md) mapping |
| `text` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | The contents of the live draft |

## Type

[`SendMessageAction`](../../type/SendMessageAction/README.md)

Other constructors of this type : [`sendMessageTypingAction`](../../constructor/sendMessageTypingAction/README.md) , [`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md) , [`sendMessageRecordVideoAction`](../../constructor/sendMessageRecordVideoAction/README.md) , [`sendMessageUploadVideoAction`](../../constructor/sendMessageUploadVideoAction/README.md) , [`sendMessageRecordAudioAction`](../../constructor/sendMessageRecordAudioAction/README.md) , [`sendMessageUploadAudioAction`](../../constructor/sendMessageUploadAudioAction/README.md) , [`sendMessageUploadPhotoAction`](../../constructor/sendMessageUploadPhotoAction/README.md) , [`sendMessageUploadDocumentAction`](../../constructor/sendMessageUploadDocumentAction/README.md) , [`sendMessageGeoLocationAction`](../../constructor/sendMessageGeoLocationAction/README.md) , [`sendMessageChooseContactAction`](../../constructor/sendMessageChooseContactAction/README.md) , [`sendMessageGamePlayAction`](../../constructor/sendMessageGamePlayAction/README.md) , [`sendMessageRecordRoundAction`](../../constructor/sendMessageRecordRoundAction/README.md) , [`sendMessageUploadRoundAction`](../../constructor/sendMessageUploadRoundAction/README.md) , [`speakingInGroupCallAction`](../../constructor/speakingInGroupCallAction/README.md) , [`sendMessageHistoryImportAction`](../../constructor/sendMessageHistoryImportAction/README.md) , [`sendMessageChooseStickerAction`](../../constructor/sendMessageChooseStickerAction/README.md) , [`sendMessageEmojiInteraction`](../../constructor/sendMessageEmojiInteraction/README.md) , [`sendMessageEmojiInteractionSeen`](../../constructor/sendMessageEmojiInteractionSeen/README.md) , [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) , [`sendMessageRichMessageDraftAction`](../../constructor/sendMessageRichMessageDraftAction/README.md) , [`sendMessageStopDraftAction`](../../constructor/sendMessageStopDraftAction/README.md)

## Related

[`sendMessageStopDraftAction`](../../constructor/sendMessageStopDraftAction/README.md) , [`sendMessageRichMessageDraftAction`](../../constructor/sendMessageRichMessageDraftAction/README.md) , [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) , [`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md) , [`sendMessageTypingAction`](../../constructor/sendMessageTypingAction/README.md) , [`sendMessageChooseContactAction`](../../constructor/sendMessageChooseContactAction/README.md) , [`sendMessageChooseStickerAction`](../../constructor/sendMessageChooseStickerAction/README.md) , [`sendMessageGamePlayAction`](../../constructor/sendMessageGamePlayAction/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 216](../../layer/216/README.md) : Added
