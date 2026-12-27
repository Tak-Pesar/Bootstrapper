[Overview](../../README.md) / [Layers](../../layers.md) / Layer 138

# Layer 138

Compared with layer 137

* Date : 2022-01-28
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/581b84afe07951331c158eaa07f3fb1e8d5dc266/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 137](../../layer/137/README.md)
* Next : [Layer 139](../../layer/139/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/138/](https://tl.liveproto.dev/layer/138/)

## Methods `+3 ~1`

### Added 3

```diff
+ messages.getUnreadReactions#e85bae1a peer:InputPeer offset_id:int add_offset:int limit:int max_id:int min_id:int = messages.Messages;
+ messages.readReactions#82e251d7 peer:InputPeer = messages.AffectedHistory;
+ messages.translateText#24ce6dee flags:# peer:flags.0?InputPeer msg_id:flags.0?int text:flags.1?string from_lang:flags.2?string to_lang:string = messages.TranslatedText;
```

[`messages.getUnreadReactions`](../../method/messages.getUnreadReactions/README.md) , [`messages.readReactions`](../../method/messages.readReactions/README.md) , [`messages.translateText`](../../method/messages.translateText/README.md)

### Changed 1

```diff
- messages.sendReaction#25690ce4 flags:# peer:InputPeer msg_id:int reaction:flags.0?string = Updates;
+ messages.sendReaction#25690ce4 flags:# big:flags.1?true peer:InputPeer msg_id:int reaction:flags.0?string = Updates;
```

[`messages.sendReaction`](../../method/messages.sendReaction/README.md)

## Constructors `+3 ~4 -1`

### Added 3

```diff
+ messagePeerReaction#51b67eff flags:# big:flags.0?true unread:flags.1?true peer_id:Peer reaction:string = MessagePeerReaction;
+ messages.translateNoResult#67ca4737 = messages.TranslatedText;
+ messages.translateResultText#a214f7d0 text:string = messages.TranslatedText;
```

[`messagePeerReaction`](../../constructor/messagePeerReaction/README.md)

### Changed 4

```diff
- dialog#2c171f72 flags:# pinned:flags.2?true unread_mark:flags.3?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage folder_id:flags.4?int = Dialog;
+ dialog#a8edd0f5 flags:# pinned:flags.2?true unread_mark:flags.3?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_mentions_count:int unread_reactions_count:int notify_settings:PeerNotifySettings pts:flags.0?int draft:flags.1?DraftMessage folder_id:flags.4?int = Dialog;
- messageReactions#87b6e36 flags:# min:flags.0?true can_see_list:flags.2?true results:Vector<ReactionCount> recent_reactons:flags.1?Vector<MessageUserReaction> = MessageReactions;
+ messageReactions#4f2b9479 flags:# min:flags.0?true can_see_list:flags.2?true results:Vector<ReactionCount> recent_reactions:flags.1?Vector<MessagePeerReaction> = MessageReactions;
- messages.messageReactionsList#a366923c flags:# count:int reactions:Vector<MessageUserReaction> users:Vector<User> next_offset:flags.0?string = messages.MessageReactionsList;
+ messages.messageReactionsList#31bd492d flags:# count:int reactions:Vector<MessagePeerReaction> chats:Vector<Chat> users:Vector<User> next_offset:flags.0?string = messages.MessageReactionsList;
- stickerSet#d7df217a flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int thumb_version:flags.4?int count:int hash:int = StickerSet;
+ stickerSet#d7df217a flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true animated:flags.5?true gifs:flags.6?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumbs:flags.4?Vector<PhotoSize> thumb_dc_id:flags.4?int thumb_version:flags.4?int count:int hash:int = StickerSet;
```

[`dialog`](../../constructor/dialog/README.md) , [`messageReactions`](../../constructor/messageReactions/README.md) , [`messages.messageReactionsList`](../../constructor/messages.messageReactionsList/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md)

### Removed 1

```diff
- messageUserReaction#932844fa user_id:long reaction:string = MessageUserReaction;
```

## Types `+2 -1`

### Added 2

[`MessagePeerReaction`](../../type/MessagePeerReaction/README.md) , [`messages.TranslatedText`](../../type/messages.TranslatedText/README.md)

### Removed 1

`MessageUserReaction`
