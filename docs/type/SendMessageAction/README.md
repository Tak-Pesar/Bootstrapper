[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SendMessageAction

# SendMessageAction

User actions. Use this to provide users with detailed info about their chat partner's actions: typing or sending attachments of all kinds

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SendMessageAction/](https://tl.liveproto.dev/type/SendMessageAction/)
* Telegram docs : [core.telegram.org/type/SendMessageAction](https://core.telegram.org/type/SendMessageAction)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`sendMessageTypingAction`](../../constructor/sendMessageTypingAction/README.md) | `#16bf744e` | User is typing |
| [`sendMessageCancelAction`](../../constructor/sendMessageCancelAction/README.md) | `#fd5ec8f5` | Invalidate all previous action updates. E.g. when user deletes entered text or aborts a video upload |
| [`sendMessageRecordVideoAction`](../../constructor/sendMessageRecordVideoAction/README.md) | `#a187d66f` | User is recording a video |
| [`sendMessageUploadVideoAction`](../../constructor/sendMessageUploadVideoAction/README.md) | `#e9763aec` | User is uploading a video |
| [`sendMessageRecordAudioAction`](../../constructor/sendMessageRecordAudioAction/README.md) | `#d52f73f7` | User is recording a voice message |
| [`sendMessageUploadAudioAction`](../../constructor/sendMessageUploadAudioAction/README.md) | `#f351d7ab` | User is uploading a voice message |
| [`sendMessageUploadPhotoAction`](../../constructor/sendMessageUploadPhotoAction/README.md) | `#d1d34a26` | User is uploading a photo |
| [`sendMessageUploadDocumentAction`](../../constructor/sendMessageUploadDocumentAction/README.md) | `#aa0cd9e4` | User is uploading a file |
| [`sendMessageGeoLocationAction`](../../constructor/sendMessageGeoLocationAction/README.md) | `#176f8ba1` | User is selecting a location to share |
| [`sendMessageChooseContactAction`](../../constructor/sendMessageChooseContactAction/README.md) | `#628cbc6f` | User is selecting a contact to share |
| [`sendMessageGamePlayAction`](../../constructor/sendMessageGamePlayAction/README.md) | `#dd6a8f48` | User is playing a game |
| [`sendMessageRecordRoundAction`](../../constructor/sendMessageRecordRoundAction/README.md) | `#88f27fbc` | User is recording a round video to share |
| [`sendMessageUploadRoundAction`](../../constructor/sendMessageUploadRoundAction/README.md) | `#243e1c66` | User is uploading a round video |
| [`speakingInGroupCallAction`](../../constructor/speakingInGroupCallAction/README.md) | `#d92c2285` | User is currently speaking in the group call |
| [`sendMessageHistoryImportAction`](../../constructor/sendMessageHistoryImportAction/README.md) | `#dbda9246` | Chat history is being imported |
| [`sendMessageChooseStickerAction`](../../constructor/sendMessageChooseStickerAction/README.md) | `#b05ac6b1` | User is choosing a sticker |
| [`sendMessageEmojiInteraction`](../../constructor/sendMessageEmojiInteraction/README.md) | `#25972bcb` | User has clicked on an animated emoji triggering a reaction, click here for more info |
| [`sendMessageEmojiInteractionSeen`](../../constructor/sendMessageEmojiInteractionSeen/README.md) | `#b665902e` | User is watching an animated emoji reaction triggered by another user, click here for more info |
| [`sendMessageTextDraftAction`](../../constructor/sendMessageTextDraftAction/README.md) | `#3630b85a` | Used by bots to implement live message streaming |
| [`inputSendMessageRichMessageDraftAction`](../../constructor/inputSendMessageRichMessageDraftAction/README.md) | `#a937c7be` |  |
| [`sendMessageRichMessageDraftAction`](../../constructor/sendMessageRichMessageDraftAction/README.md) | `#52564893` |  |
| [`sendMessageStopDraftAction`](../../constructor/sendMessageStopDraftAction/README.md) | `#fbf902b0` |  |

## Signature

```tl
sendMessageTypingAction#16bf744e = SendMessageAction;
sendMessageCancelAction#fd5ec8f5 = SendMessageAction;
sendMessageRecordVideoAction#a187d66f = SendMessageAction;
sendMessageUploadVideoAction#e9763aec progress:int = SendMessageAction;
sendMessageRecordAudioAction#d52f73f7 = SendMessageAction;
sendMessageUploadAudioAction#f351d7ab progress:int = SendMessageAction;
sendMessageUploadPhotoAction#d1d34a26 progress:int = SendMessageAction;
sendMessageUploadDocumentAction#aa0cd9e4 progress:int = SendMessageAction;
sendMessageGeoLocationAction#176f8ba1 = SendMessageAction;
sendMessageChooseContactAction#628cbc6f = SendMessageAction;
sendMessageGamePlayAction#dd6a8f48 = SendMessageAction;
sendMessageRecordRoundAction#88f27fbc = SendMessageAction;
sendMessageUploadRoundAction#243e1c66 progress:int = SendMessageAction;
speakingInGroupCallAction#d92c2285 = SendMessageAction;
sendMessageHistoryImportAction#dbda9246 progress:int = SendMessageAction;
sendMessageChooseStickerAction#b05ac6b1 = SendMessageAction;
sendMessageEmojiInteraction#25972bcb emoticon:string msg_id:int interaction:DataJSON = SendMessageAction;
sendMessageEmojiInteractionSeen#b665902e emoticon:string = SendMessageAction;
sendMessageTextDraftAction#3630b85a flags:# can_stop:flags.0?true keep_on_stop:flags.1?true random_id:long text:TextWithEntities = SendMessageAction;
inputSendMessageRichMessageDraftAction#a937c7be flags:# can_stop:flags.0?true keep_on_stop:flags.1?true random_id:long rich_message:InputRichMessage = SendMessageAction;
sendMessageRichMessageDraftAction#52564893 flags:# can_stop:flags.0?true keep_on_stop:flags.1?true random_id:long rich_message:RichMessage = SendMessageAction;
sendMessageStopDraftAction#fbf902b0 random_id:long = SendMessageAction;
```

## Used by

### Accepted by 1

[`messages.setTyping`](../../method/messages.setTyping/README.md)

### Contained in 3

[`updateChannelUserTyping`](../../constructor/updateChannelUserTyping/README.md) , [`updateChatUserTyping`](../../constructor/updateChatUserTyping/README.md) , [`updateUserTyping`](../../constructor/updateUserTyping/README.md)

## Layer history

* [Layer 18](../../layer/18/README.md) : Added
