[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputSendMessageRichMessageDraftAction

# inputSendMessageRichMessageDraftAction

```tl
inputSendMessageRichMessageDraftAction#a937c7be flags:# can_stop:flags.0?true keep_on_stop:flags.1?true random_id:long rich_message:InputRichMessage = SendMessageAction;
```

* ID : `#a937c7be`
* Schema : API , Layer 233
* Added : [Layer 227](../../layer/227/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputSendMessageRichMessageDraftAction/](https://tl.liveproto.dev/constructor/inputSendMessageRichMessageDraftAction/)
* Telegram docs : [core.telegram.org/constructor/inputSendMessageRichMessageDraftAction](https://core.telegram.org/constructor/inputSendMessageRichMessageDraftAction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `can_stop` | `true` | Flag `flags.0` |  |
| `keep_on_stop` | `true` | Flag `flags.1` |  |
| `random_id` | `long` | Required |  |
| `rich_message` | [`InputRichMessage`](../../type/InputRichMessage/README.md) | Required |  |

## Type

[`SendMessageAction`](../../type/SendMessageAction/README.md)

Other constructors of this type : [`sendMessageTypingAction`](../../constructor/sendMessageTypingAction/README.md) , [`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md) , [`sendMessageRecordVideoAction`](../../constructor/sendMessageRecordVideoAction/README.md) , [`sendMessageUploadVideoAction`](../../constructor/sendMessageUploadVideoAction/README.md) , [`sendMessageRecordAudioAction`](../../constructor/sendMessageRecordAudioAction/README.md) , [`sendMessageUploadAudioAction`](../../constructor/sendMessageUploadAudioAction/README.md) , [`sendMessageUploadPhotoAction`](../../constructor/sendMessageUploadPhotoAction/README.md) , [`sendMessageUploadDocumentAction`](../../constructor/sendMessageUploadDocumentAction/README.md) , [`sendMessageGeoLocationAction`](../../constructor/sendMessageGeoLocationAction/README.md) , [`sendMessageChooseContactAction`](../../constructor/sendMessageChooseContactAction/README.md) , [`sendMessageGamePlayAction`](../../constructor/sendMessageGamePlayAction/README.md) , [`sendMessageRecordRoundAction`](../../constructor/sendMessageRecordRoundAction/README.md) , [`sendMessageUploadRoundAction`](../../constructor/sendMessageUploadRoundAction/README.md) , [`speakingInGroupCallAction`](../../constructor/speakingInGroupCallAction/README.md) , [`sendMessageHistoryImportAction`](../../constructor/sendMessageHistoryImportAction/README.md) , [`sendMessageChooseStickerAction`](../../constructor/sendMessageChooseStickerAction/README.md) , [`sendMessageEmojiInteraction`](../../constructor/sendMessageEmojiInteraction/README.md) , [`sendMessageEmojiInteractionSeen`](../../constructor/sendMessageEmojiInteractionSeen/README.md) , [`sendMessageTextDraftAction`](../../constructor/sendMessageTextDraftAction/README.md) , [`sendMessageRichMessageDraftAction`](../../constructor/sendMessageRichMessageDraftAction/README.md) , [`sendMessageStopDraftAction`](../../constructor/sendMessageStopDraftAction/README.md)

## Related

[`sendMessageRichMessageDraftAction`](../../constructor/sendMessageRichMessageDraftAction/README.md) , [`sendMessageStopDraftAction`](../../constructor/sendMessageStopDraftAction/README.md) , [`sendMessageTextDraftAction`](../../constructor/sendMessageTextDraftAction/README.md) , [`inputRichMessage`](../../constructor/inputRichMessage/README.md) , [`inputRichMessageHTML`](../../constructor/inputRichMessageHTML/README.md) , [`inputRichMessageMarkdown`](../../constructor/inputRichMessageMarkdown/README.md) , [`inputBotInlineMessageRichMessage`](../../constructor/inputBotInlineMessageRichMessage/README.md) , [`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md)

## Layer history

* [Layer 229](../../layer/229/README.md) : Changed
* [Layer 227](../../layer/227/README.md) : Added
