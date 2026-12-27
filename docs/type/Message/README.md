[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Message

# Message

Object describing a message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Message/](https://tl.liveproto.dev/type/Message/)
* Telegram docs : [core.telegram.org/type/Message](https://core.telegram.org/type/Message)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messageEmpty`](../../constructor/messageEmpty/README.md) | `#90a6ca84` | Empty constructor, non-existent message |
| [`message`](../../constructor/message/README.md) | `#7600b9d3` | A message |
| [`messageService`](../../constructor/messageService/README.md) | `#7a800e0a` | Indicates a service message |

## Signature

```tl
messageEmpty#90a6ca84 flags:# id:int peer_id:flags.0?Peer = Message;
message#7600b9d3 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true noforwards:flags.26?true invert_media:flags.27?true flags2:# offline:flags2.1?true video_processing_pending:flags2.4?true paid_suggested_post_stars:flags2.8?true paid_suggested_post_ton:flags2.9?true id:int from_id:flags.8?Peer from_boosts_applied:flags.29?int from_rank:flags2.12?string peer_id:Peer saved_peer_id:flags.28?Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long via_business_bot_id:flags2.0?long guestchat_via_from:flags2.19?Peer reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long reactions:flags.20?MessageReactions restriction_reason:flags.22?Vector<RestrictionReason> ttl_period:flags.25?int quick_reply_shortcut_id:flags.30?int effect:flags2.2?long factcheck:flags2.3?FactCheck report_delivery_until_date:flags2.5?int paid_message_stars:flags2.6?long suggested_post:flags2.7?SuggestedPost schedule_repeat_period:flags2.10?int summary_from_language:flags2.11?string rich_message:flags2.13?RichMessage = Message;
messageService#7a800e0a flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true reactions_are_possible:flags.9?true silent:flags.13?true post:flags.14?true legacy:flags.19?true id:int from_id:flags.8?Peer peer_id:Peer saved_peer_id:flags.28?Peer reply_to:flags.3?MessageReplyHeader date:int action:MessageAction reactions:flags.20?MessageReactions ttl_period:flags.25?int = Message;
```

## Used by

### Contained in 34

[`channelAdminLogEventActionDeleteMessage`](../../constructor/channelAdminLogEventActionDeleteMessage/README.md) , [`channelAdminLogEventActionEditMessage`](../../constructor/channelAdminLogEventActionEditMessage/README.md) , [`channelAdminLogEventActionSendMessage`](../../constructor/channelAdminLogEventActionSendMessage/README.md) , [`channelAdminLogEventActionStopPoll`](../../constructor/channelAdminLogEventActionStopPoll/README.md) , [`channelAdminLogEventActionUpdatePinned`](../../constructor/channelAdminLogEventActionUpdatePinned/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.dialogs`](../../constructor/messages.dialogs/README.md) , [`messages.dialogsSlice`](../../constructor/messages.dialogsSlice/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.forumTopics`](../../constructor/messages.forumTopics/README.md) , [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md) , [`messages.quickReplies`](../../constructor/messages.quickReplies/README.md) , [`messages.savedDialogs`](../../constructor/messages.savedDialogs/README.md) , [`messages.savedDialogsSlice`](../../constructor/messages.savedDialogsSlice/README.md) , [`messages.searchResultsCalendar`](../../constructor/messages.searchResultsCalendar/README.md) , [`publicForwardMessage`](../../constructor/publicForwardMessage/README.md) , [`storyReactionPublicForward`](../../constructor/storyReactionPublicForward/README.md) , [`storyViewPublicForward`](../../constructor/storyViewPublicForward/README.md) , [`updateBotEditBusinessMessage`](../../constructor/updateBotEditBusinessMessage/README.md) , [`updateBotGuestChatQuery`](../../constructor/updateBotGuestChatQuery/README.md) , [`updateBotNewBusinessMessage`](../../constructor/updateBotNewBusinessMessage/README.md) , [`updateBusinessBotCallbackQuery`](../../constructor/updateBusinessBotCallbackQuery/README.md) , [`updateEditChannelMessage`](../../constructor/updateEditChannelMessage/README.md) , [`updateEditMessage`](../../constructor/updateEditMessage/README.md) , [`updateNewChannelMessage`](../../constructor/updateNewChannelMessage/README.md) , [`updateNewMessage`](../../constructor/updateNewMessage/README.md) , [`updateNewScheduledMessage`](../../constructor/updateNewScheduledMessage/README.md) , [`updateQuickReplyMessage`](../../constructor/updateQuickReplyMessage/README.md) , [`updates.channelDifference`](../../constructor/updates.channelDifference/README.md) , [`updates.channelDifferenceTooLong`](../../constructor/updates.channelDifferenceTooLong/README.md) , [`updates.difference`](../../constructor/updates.difference/README.md) , [`updates.differenceSlice`](../../constructor/updates.differenceSlice/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
