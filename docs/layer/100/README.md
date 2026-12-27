[Overview](../../README.md) / [Layers](../../layers.md) / Layer 100

# Layer 100

Compared with layer 99

* Date : 2019-05-27
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/c4aac5fa0e39a00212959abbbcdca0667c3436bd/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 99](../../layer/99/README.md)
* Next : [Layer 101](../../layer/101/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/100/](https://tl.liveproto.dev/layer/100/)

## Methods `+6 ~2`

### Added 6

```diff
+ channels.getBroadcastsForDiscussion#1a87f304 = messages.Chats;
+ channels.getGroupsForDiscussion#f5dad378 = messages.Chats;
+ channels.setDiscussionGroup#40582bb2 broadcast:InputChannel group:InputChannel = Bool;
+ messages.acceptUrlAuth#f729ea98 flags:# write_allowed:flags.0?true peer:InputPeer msg_id:int button_id:int = UrlAuthResult;
+ messages.getSearchCounters#732eef00 peer:InputPeer filters:Vector<MessagesFilter> = Vector<messages.SearchCounter>;
+ messages.requestUrlAuth#e33f5613 peer:InputPeer msg_id:int button_id:int = UrlAuthResult;
```

[`channels.getGroupsForDiscussion`](../../method/channels.getGroupsForDiscussion/README.md) , [`channels.setDiscussionGroup`](../../method/channels.setDiscussionGroup/README.md) , [`messages.acceptUrlAuth`](../../method/messages.acceptUrlAuth/README.md) , [`messages.getSearchCounters`](../../method/messages.getSearchCounters/README.md) , [`messages.requestUrlAuth`](../../method/messages.requestUrlAuth/README.md)

### Changed 2

```diff
- contacts.getTopPeers#d4982db5 flags:# correspondents:flags.0?true bots_pm:flags.1?true bots_inline:flags.2?true phone_calls:flags.3?true groups:flags.10?true channels:flags.15?true offset:int limit:int hash:int = contacts.TopPeers;
+ contacts.getTopPeers#d4982db5 flags:# correspondents:flags.0?true bots_pm:flags.1?true bots_inline:flags.2?true phone_calls:flags.3?true forward_users:flags.4?true forward_chats:flags.5?true groups:flags.10?true channels:flags.15?true offset:int limit:int hash:int = contacts.TopPeers;
- messages.searchGlobal#9e3cacb0 q:string offset_date:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
+ messages.searchGlobal#f79c611 q:string offset_rate:int offset_peer:InputPeer offset_id:int limit:int = messages.Messages;
```

[`contacts.getTopPeers`](../../method/contacts.getTopPeers/README.md) , [`messages.searchGlobal`](../../method/messages.searchGlobal/README.md)

## Constructors `+19 ~6 -1`

### Added 19

```diff
+ channelAdminLogEventActionChangeLinkedChat#a26f881b prev_value:int new_value:int = ChannelAdminLogEventAction;
+ inputChannelFromMessage#2a286531 peer:InputPeer msg_id:int channel_id:int = InputChannel;
+ inputKeyboardButtonUrlAuth#d02e7fd4 flags:# request_write_access:flags.0?true text:string fwd_text:flags.1?string url:string bot:InputUser = KeyboardButton;
+ inputPeerChannelFromMessage#9c95f7bb peer:InputPeer msg_id:int channel_id:int = InputPeer;
+ inputPeerUserFromMessage#17bae2e6 peer:InputPeer msg_id:int user_id:int = InputPeer;
+ inputPrivacyKeyPhoneNumber#352dafa = InputPrivacyKey;
+ inputPrivacyValueAllowChatParticipants#4c81c1ba chats:Vector<int> = InputPrivacyRule;
+ inputPrivacyValueDisallowChatParticipants#d82363af chats:Vector<int> = InputPrivacyRule;
+ inputUserFromMessage#2d117597 peer:InputPeer msg_id:int user_id:int = InputUser;
+ keyboardButtonUrlAuth#10b78d29 flags:# text:string fwd_text:flags.0?string url:string button_id:int = KeyboardButton;
+ messages.searchCounter#e844ebff flags:# inexact:flags.1?true filter:MessagesFilter count:int = messages.SearchCounter;
+ privacyKeyPhoneNumber#d19ae46d = PrivacyKey;
+ privacyValueAllowChatParticipants#18be796b chats:Vector<int> = PrivacyRule;
+ privacyValueDisallowChatParticipants#acae0690 chats:Vector<int> = PrivacyRule;
+ topPeerCategoryForwardChats#fbeec0f0 = TopPeerCategory;
+ topPeerCategoryForwardUsers#a8406ca9 = TopPeerCategory;
+ urlAuthResultAccepted#8f8c0e4e url:string = UrlAuthResult;
+ urlAuthResultDefault#a9d6db1f = UrlAuthResult;
+ urlAuthResultRequest#92d33a0e flags:# request_write_access:flags.0?true bot:User domain:string = UrlAuthResult;
```

[`channelAdminLogEventActionChangeLinkedChat`](../../constructor/channelAdminLogEventActionChangeLinkedChat/README.md) , [`inputChannelFromMessage`](../../constructor/inputChannelFromMessage/README.md) , [`inputPeerChannelFromMessage`](../../constructor/inputPeerChannelFromMessage/README.md) , [`inputPeerUserFromMessage`](../../constructor/inputPeerUserFromMessage/README.md) , [`inputPrivacyKeyPhoneNumber`](../../constructor/inputPrivacyKeyPhoneNumber/README.md) , [`inputPrivacyValueAllowChatParticipants`](../../constructor/inputPrivacyValueAllowChatParticipants/README.md) , [`inputPrivacyValueDisallowChatParticipants`](../../constructor/inputPrivacyValueDisallowChatParticipants/README.md) , [`inputUserFromMessage`](../../constructor/inputUserFromMessage/README.md) , [`messages.searchCounter`](../../constructor/messages.searchCounter/README.md) , [`privacyKeyPhoneNumber`](../../constructor/privacyKeyPhoneNumber/README.md) , [`privacyValueAllowChatParticipants`](../../constructor/privacyValueAllowChatParticipants/README.md) , [`privacyValueDisallowChatParticipants`](../../constructor/privacyValueDisallowChatParticipants/README.md) , [`topPeerCategoryForwardChats`](../../constructor/topPeerCategoryForwardChats/README.md) , [`topPeerCategoryForwardUsers`](../../constructor/topPeerCategoryForwardUsers/README.md) , [`urlAuthResultAccepted`](../../constructor/urlAuthResultAccepted/README.md) , [`urlAuthResultDefault`](../../constructor/urlAuthResultDefault/README.md) , [`urlAuthResultRequest`](../../constructor/urlAuthResultRequest/README.md)

### Changed 6

```diff
- account.privacyRules#554abb6f rules:Vector<PrivacyRule> users:Vector<User> = account.PrivacyRules;
+ account.privacyRules#50a04e45 rules:Vector<PrivacyRule> chats:Vector<Chat> users:Vector<User> = account.PrivacyRules;
- channel#4df30834 flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
+ channel#4df30834 flags:# creator:flags.0?true left:flags.2?true broadcast:flags.5?true verified:flags.7?true megagroup:flags.8?true restricted:flags.9?true signatures:flags.11?true min:flags.12?true scam:flags.19?true has_link:flags.20?true id:int access_hash:flags.13?long title:string username:flags.6?string photo:ChatPhoto date:int version:int restriction_reason:flags.9?string admin_rights:flags.14?ChatAdminRights banned_rights:flags.15?ChatBannedRights default_banned_rights:flags.18?ChatBannedRights participants_count:flags.17?int = Chat;
- channelFull#3648977 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_view_stats:flags.12?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int pts:int = ChatFull;
+ channelFull#9882e516 flags:# can_view_participants:flags.3?true can_set_username:flags.6?true can_set_stickers:flags.7?true hidden_prehistory:flags.10?true can_view_stats:flags.12?true id:int about:string participants_count:flags.0?int admins_count:flags.1?int kicked_count:flags.2?int banned_count:flags.2?int online_count:flags.13?int read_inbox_max_id:int read_outbox_max_id:int unread_count:int chat_photo:Photo notify_settings:PeerNotifySettings exported_invite:ExportedChatInvite bot_info:Vector<BotInfo> migrated_from_chat_id:flags.4?int migrated_from_max_id:flags.4?int pinned_msg_id:flags.5?int stickerset:flags.8?StickerSet available_min_id:flags.9?int folder_id:flags.11?int linked_chat_id:flags.13?int pts:int = ChatFull;
- message#44f9b43d flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true id:int from_id:flags.8?int to_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long = Message;
+ message#44f9b43d flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true id:int from_id:flags.8?int to_id:Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?int reply_to_msg_id:flags.3?int date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long = Message;
- messages.messagesSlice#a6c47aaa flags:# inexact:flags.1?true count:int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
+ messages.messagesSlice#c8edce1e flags:# inexact:flags.1?true count:int next_rate:flags.0?int messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Messages;
- messageService#9e19a1f6 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true id:int from_id:flags.8?int to_id:Peer reply_to_msg_id:flags.3?int date:int action:MessageAction = Message;
+ messageService#9e19a1f6 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true legacy:flags.19?true id:int from_id:flags.8?int to_id:Peer reply_to_msg_id:flags.3?int date:int action:MessageAction = Message;
```

[`account.privacyRules`](../../constructor/account.privacyRules/README.md) , [`channel`](../../constructor/channel/README.md) , [`channelFull`](../../constructor/channelFull/README.md) , [`message`](../../constructor/message/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messageService`](../../constructor/messageService/README.md)

### Removed 1

```diff
- contactLinkHasPhone#268f3f59 = ContactLink;
```

## Types `+2`

### Added 2

[`messages.SearchCounter`](../../type/messages.SearchCounter/README.md) , [`UrlAuthResult`](../../type/UrlAuthResult/README.md)
