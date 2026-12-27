[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / sendMessageRichMessageDraftAction

# sendMessageRichMessageDraftAction

```tl
sendMessageRichMessageDraftAction#52564893 flags:# can_stop:flags.0?true keep_on_stop:flags.1?true random_id:long rich_message:RichMessage = SendMessageAction;
```

* ID : `#52564893`
* Schema : API , Layer 233
* Added : [Layer 227](../../layer/227/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/sendMessageRichMessageDraftAction/](https://tl.liveproto.dev/constructor/sendMessageRichMessageDraftAction/)
* Telegram docs : [core.telegram.org/constructor/sendMessageRichMessageDraftAction](https://core.telegram.org/constructor/sendMessageRichMessageDraftAction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `can_stop` | `true` | Flag `flags.0` |  |
| `keep_on_stop` | `true` | Flag `flags.1` |  |
| `random_id` | `long` | Required |  |
| `rich_message` | [`RichMessage`](../../type/RichMessage/README.md) | Required |  |

## Type

[`SendMessageAction`](../../type/SendMessageAction/README.md)

Other constructors of this type : [`sendMessageTypingAction`](../../constructor/sendMessageTypingAction/README.md) , [`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md) , [`sendMessageRecordVideoAction`](../../constructor/sendMessageRecordVideoAction/README.md) , [`sendMessageUploadVideoAction`](../../constructor/sendMessageUploadVideoAction/README.md) , [`sendMessageRecordAudioAction`](../../constructor/sendMessageRecordAudioAction/README.md) , [`sendMessageUploadAudioAction`](../../constructor/sendMessageUploadAudioAction/README.md) , [`sendMessageUploadPhotoAction`](../../constructor/sendMessageUploadPhotoAction/README.md) , [`sendMessageUploadDocumentAction`](../../constructor/sendMessageUploadDocumentAction/README.md) , [`sendMessageGeoLocationAction`](../../constructor/sendMessageGeoLocationAction/README.md) , [`sendMessageChooseContactAction`](../../constructor/sendMessageChooseContactAction/README.md) , [`sendMessageGamePlayAction`](../../constructor/sendMessageGamePlayAction/README.md) , [`sendMessageRecordRoundAction`](../../constructor/sendMessageRecordRoundAction/README.md) , [`sendMessageUploadRoundAction`](../../constructor/sendMessageUploadRoundAction/README.md) , [`speakingInGroupCallAction`](../../constructor/speakingInGroupCallAction/README.md) , [`sendMessageHistoryImportAction`](../../constructor/sendMessageHistoryImportAction/README.md) , [`sendMessageChooseStickerAction`](../../constructor/sendMessageChooseStickerAction/README.md) , [`sendMessageEmojiInteraction`](../../constructor/sendMessageEmojiInteraction/README.md) , [`sendMessageEmojiInteractionSeen`](../../constructor/sendMessageEmojiInteractionSeen/README.md) , [`sendMessageTextDraftAction`](../../constructor/sendMessageTextDraftAction/README.md) , [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) , [`sendMessageStopDraftAction`](../../constructor/sendMessageStopDraftAction/README.md)

## Related

[`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) , [`sendMessageStopDraftAction`](../../constructor/sendMessageStopDraftAction/README.md) , [`sendMessageTextDraftAction`](../../constructor/sendMessageTextDraftAction/README.md) , [`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md) , [`sendMessageTypingAction`](../../constructor/sendMessageTypingAction/README.md) , [`sendMessageChooseContactAction`](../../constructor/sendMessageChooseContactAction/README.md) , [`sendMessageChooseStickerAction`](../../constructor/sendMessageChooseStickerAction/README.md) , [`sendMessageGamePlayAction`](../../constructor/sendMessageGamePlayAction/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 227](../../layer/227/README.md) : Added
