[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / sendMessageEmojiInteraction

# sendMessageEmojiInteraction

User has clicked on an animated emoji triggering a reaction, click here for more info

```tl
sendMessageEmojiInteraction#25972bcb emoticon:string msg_id:int interaction:DataJSON = SendMessageAction;
```

* ID : `#25972bcb`
* Schema : API , Layer 233
* Added : [Layer 133](../../layer/133/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/sendMessageEmojiInteraction/](https://tl.liveproto.dev/constructor/sendMessageEmojiInteraction/)
* Telegram docs : [core.telegram.org/constructor/sendMessageEmojiInteraction](https://core.telegram.org/constructor/sendMessageEmojiInteraction)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `emoticon` | `string` | Required | Emoji |
| `msg_id` | `int` | Required | Message ID of the animated emoji that was clicked |
| `interaction` | [`DataJSON`](../../type/DataJSON/README.md) | Required | A JSON object with interaction info, click here for more info |

## Type

[`SendMessageAction`](../../type/SendMessageAction/README.md)

Other constructors of this type : [`sendMessageTypingAction`](../../constructor/sendMessageTypingAction/README.md) , [`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md) , [`sendMessageRecordVideoAction`](../../constructor/sendMessageRecordVideoAction/README.md) , [`sendMessageUploadVideoAction`](../../constructor/sendMessageUploadVideoAction/README.md) , [`sendMessageRecordAudioAction`](../../constructor/sendMessageRecordAudioAction/README.md) , [`sendMessageUploadAudioAction`](../../constructor/sendMessageUploadAudioAction/README.md) , [`sendMessageUploadPhotoAction`](../../constructor/sendMessageUploadPhotoAction/README.md) , [`sendMessageUploadDocumentAction`](../../constructor/sendMessageUploadDocumentAction/README.md) , [`sendMessageGeoLocationAction`](../../constructor/sendMessageGeoLocationAction/README.md) , [`sendMessageChooseContactAction`](../../constructor/sendMessageChooseContactAction/README.md) , [`sendMessageGamePlayAction`](../../constructor/sendMessageGamePlayAction/README.md) , [`sendMessageRecordRoundAction`](../../constructor/sendMessageRecordRoundAction/README.md) , [`sendMessageUploadRoundAction`](../../constructor/sendMessageUploadRoundAction/README.md) , [`speakingInGroupCallAction`](../../constructor/speakingInGroupCallAction/README.md) , [`sendMessageHistoryImportAction`](../../constructor/sendMessageHistoryImportAction/README.md) , [`sendMessageChooseStickerAction`](../../constructor/sendMessageChooseStickerAction/README.md) , [`sendMessageEmojiInteractionSeen`](../../constructor/sendMessageEmojiInteractionSeen/README.md) , [`sendMessageTextDraftAction`](../../constructor/sendMessageTextDraftAction/README.md) , [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) , [`sendMessageRichMessageDraftAction`](../../constructor/sendMessageRichMessageDraftAction/README.md) , [`sendMessageStopDraftAction`](../../constructor/sendMessageStopDraftAction/README.md)

## Related

[`sendMessageEmojiInteractionSeen`](../../constructor/sendMessageEmojiInteractionSeen/README.md) , [`messageEntityCustomEmoji`](../../constructor/messageEntityCustomEmoji/README.md) , [`postInteractionCountersMessage`](../../constructor/postInteractionCountersMessage/README.md) , [`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md) , [`sendMessageTypingAction`](../../constructor/sendMessageTypingAction/README.md) , [`message`](../../constructor/message/README.md) , [`sendMessageChooseContactAction`](../../constructor/sendMessageChooseContactAction/README.md) , [`sendMessageChooseStickerAction`](../../constructor/sendMessageChooseStickerAction/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Added
