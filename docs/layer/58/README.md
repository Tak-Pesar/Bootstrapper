[Overview](../../README.md) / [Layers](../../layers.md) / Layer 58

# Layer 58

Compared with layer 57

* Date : 2016-12-30
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a248cef15d2bdbc75f0045e7c3c855285159befa/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 57](../../layer/57/README.md)
* Next : [Layer 59](../../layer/59/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/58/](https://tl.liveproto.dev/layer/58/)

## Methods `+3 ~3`

### Added 3

```diff
+ help.setBotUpdatesStatus#ec22cfcd pending_updates_count:int message:string = Bool;
+ messages.getAllChats#eba80ff0 except_ids:Vector<int> = messages.Chats;
+ messages.getCommonChats#d0a48c4 user_id:InputUser max_id:int limit:int = messages.Chats;
```

[`help.setBotUpdatesStatus`](../../method/help.setBotUpdatesStatus/README.md) , [`messages.getCommonChats`](../../method/messages.getCommonChats/README.md)

### Changed 3

```diff
- messages.setBotCallbackAnswer#c927d44b flags:# alert:flags.1?true query_id:long message:flags.0?string url:flags.2?string = Bool;
+ messages.setBotCallbackAnswer#d58f130a flags:# alert:flags.1?true query_id:long message:flags.0?string url:flags.2?string cache_time:int = Bool;
- updates.getChannelDifference#bb32d7c0 channel:InputChannel filter:ChannelMessagesFilter pts:int limit:int = updates.ChannelDifference;
+ updates.getChannelDifference#3173d78 flags:# force:flags.0?true channel:InputChannel filter:ChannelMessagesFilter pts:int limit:int = updates.ChannelDifference;
- updates.getDifference#a041495 pts:int date:int qts:int = updates.Difference;
+ updates.getDifference#25939651 flags:# pts:int pts_total_limit:flags.0?int date:int qts:int = updates.Difference;
```

[`messages.setBotCallbackAnswer`](../../method/messages.setBotCallbackAnswer/README.md) , [`updates.getChannelDifference`](../../method/updates.getChannelDifference/README.md) , [`updates.getDifference`](../../method/updates.getDifference/README.md)

## Constructors `+3 ~3 -2`

### Added 3

```diff
+ messages.chatsSlice#78f69146 count:int chats:Vector<Chat> users:Vector<User> = messages.Chats;
+ updateChannelWebPage#40771900 channel_id:int webpage:WebPage pts:int pts_count:int = Update;
+ updates.differenceTooLong#4afe8f6d pts:int = updates.Difference;
```

[`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md) , [`updateChannelWebPage`](../../constructor/updateChannelWebPage/README.md) , [`updates.differenceTooLong`](../../constructor/updates.differenceTooLong/README.md)

### Changed 3

```diff
- messages.botCallbackAnswer#b10df1fb flags:# alert:flags.1?true has_url:flags.3?true message:flags.0?string url:flags.2?string = messages.BotCallbackAnswer;
+ messages.botCallbackAnswer#36585ea4 flags:# alert:flags.1?true has_url:flags.3?true message:flags.0?string url:flags.2?string cache_time:int = messages.BotCallbackAnswer;
- messages.botResults#256709a6 flags:# gallery:flags.0?true query_id:long next_offset:flags.1?string switch_pm:flags.2?InlineBotSwitchPM results:Vector<BotInlineResult> = messages.BotResults;
+ messages.botResults#ccd3563d flags:# gallery:flags.0?true query_id:long next_offset:flags.1?string switch_pm:flags.2?InlineBotSwitchPM results:Vector<BotInlineResult> cache_time:int = messages.BotResults;
- userFull#5932fc03 flags:# blocked:flags.0?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo = UserFull;
+ userFull#f220f3f flags:# blocked:flags.0?true phone_calls_available:flags.4?true user:User about:flags.1?string link:contacts.Link profile_photo:flags.2?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo common_chats_count:int = UserFull;
```

[`messages.botCallbackAnswer`](../../constructor/messages.botCallbackAnswer/README.md) , [`messages.botResults`](../../constructor/messages.botResults/README.md) , [`userFull`](../../constructor/userFull/README.md)

### Removed 2

```diff
- sendMessageGamePlayAction#dd6a8f48 = SendMessageAction;
- sendMessageGameStopAction#15c2c99a = SendMessageAction;
```

[`sendMessageGamePlayAction`](../../constructor/sendMessageGamePlayAction/README.md)
