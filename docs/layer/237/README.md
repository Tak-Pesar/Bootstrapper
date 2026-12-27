[Overview](../../README.md) / [Layers](../../layers.md) / Layer 237

# Layer 237

Compared with layer 236

* Date : 2026-12-07
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/0828b3c121778001ff9402e18473d1d5f9d8d20d/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 236](../../layer/236/README.md)
* Next : [Layer 238](../../layer/238/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/237/](https://tl.liveproto.dev/layer/237/)

## Methods `+14 ~1`

### Added 14

```diff
+ account.confirmSimBind#6dbb3e3e flags:# phone_code_hash:string phone_code:string sim:flags.0?InputSimInfo = Updates;
+ account.confirmSimBindOutbound#f5e5a683 token:string = Updates;
+ account.getSimBindState#4e8a6aad = Updates;
+ account.reportSimBindDiagnostics#12573e2 events:Vector<InputSimBindDiagnosticEvent> = Updates;
+ account.reportSimState#3e968b8 flags:# sim_present:flags.0?true sim_changed:flags.1?true sim:flags.2?InputSimInfo = Updates;
+ account.requestSimBind#8fc93f87 settings:CodeSettings = auth.SentCode;
+ account.requestSimBindOutbound#e4c9dede = account.SimBindChallenge;
+ feed.getHiddenChannels#ed7bf82b flags:# query:flags.0?string offset:string limit:int = feed.HiddenChannels;
+ feed.getSettings#c840bdc7 = FeedSettings;
+ feed.setChannelHidden#1e9646f1 channel:InputChannel hidden:Bool = Bool;
+ feed.setExpandedView#d09bf9b7 expanded_view:Bool = FeedSettings;
+ feed.setForYouSettings#de270467 flags:# translate_to_lang:flags.0?string do_not_translate_langs:flags.1?Vector<string> = FeedSettings;
+ feed.setSelectedTab#fc22dbd8 open_added:Bool = FeedSettings;
+ feed.translatePosts#e6d7795e posts:Vector<InputFeedPost> to_lang:string = messages.TranslatedText;
```

### Changed 1

```diff
- feed.getFeed#7e76d7d3 flags:# offset_to_max_read:flags.3?true filter_id:int offset_position:flags.0?FeedPosition add_offset:int limit:int max_position:flags.1?FeedPosition min_position:flags.2?FeedPosition hash:long = feed.FeedMessages;
+ feed.getFeed#9be28f71 flags:# offset_to_max_read:flags.3?true filter_id:int settings:flags.4?FeedSourcesSettings offset_position:flags.0?FeedPosition add_offset:int limit:int max_position:flags.1?FeedPosition min_position:flags.2?FeedPosition hash:long = feed.FeedMessages;
```

## Constructors `+13 ~3`

### Added 13

```diff
+ account.simBindChallenge#7a0a14f5 token:string expires:int numbers:Vector<string> = account.SimBindChallenge;
+ account.simBindState#ea80490 flags:# bound:flags.0?true primary:flags.1?true weak:flags.2?true required:flags.4?true restricted:flags.5?true until_date:flags.3?int = account.SimBindState;
+ feed.hiddenChannel#b1e5b0c4 peer:Peer hidden_at:int = feed.HiddenChannel;
+ feed.hiddenChannels#a5c48fa count:int items:Vector<feed.HiddenChannel> chats:Vector<Chat> users:Vector<User> next_offset:string = feed.HiddenChannels;
+ feedSettings#721251fe flags:# exclude_archive:flags.0?true open_added:flags.1?true expanded_view:flags.4?true filter_ids:Vector<int> for_you_translate_to_lang:flags.2?string for_you_do_not_translate_langs:flags.3?Vector<string> = FeedSettings;
+ feedSourcesSettings#13e71cbc flags:# exclude_archive:flags.0?true filter_ids:flags.1?Vector<int> = FeedSourcesSettings;
+ inputFeedPost#86083459 peer:InputPeer msg_id:int = InputFeedPost;
+ inputFeedPostText#ebbccfce text:TextWithEntities = InputFeedPost;
+ inputSimBindDiagnosticEvent#ca57b6f6 flags:# sim_present:flags.11?true sim_changed:flags.12?true event_id:string correlation_id:flags.14?string trigger:string network:string client_date:int subscriptions:flags.0?Vector<InputSimBindDiagnosticSubscription> active_subscription_count:flags.1?int background_seconds:flags.2?int check_duration_ms:flags.3?int reason:flags.4?string ui_event:flags.5?string local_bound_subscription_id:flags.6?int code_entry:flags.7?string retriever_result:flags.8?string retriever_error:flags.15?string cached_state_age_seconds:flags.9?int last_server_outcome:flags.10?string sim:flags.13?InputSimInfo = InputSimBindDiagnosticEvent;
+ inputSimBindDiagnosticSubscription#24ece61c flags:# subscription_id:int slot_index:flags.0?int sim_state:flags.1?int home_mcc_mnc:flags.2?string = InputSimBindDiagnosticSubscription;
+ inputSimInfo#aa73cfff flags:# ambiguous:flags.1?true subscription_id:flags.0?int carrier:flags.2?string ios_token:flags.3?string = InputSimInfo;
+ updateForYouSettings#b61725ae settings:FeedSettings = Update;
+ updateSimBindState#c5adbac5 state:account.SimBindState = Update;
```

### Changed 3

```diff
- authorization#ad01d61d flags:# current:flags.0?true official_app:flags.1?true password_pending:flags.2?true encrypted_requests_disabled:flags.3?true call_requests_disabled:flags.4?true unconfirmed:flags.5?true hash:long device_model:string platform:string system_version:string api_id:int app_name:string app_version:string date_created:int date_active:int ip:string country:string region:string = Authorization;
+ authorization#ad01d61d flags:# current:flags.0?true official_app:flags.1?true password_pending:flags.2?true encrypted_requests_disabled:flags.3?true call_requests_disabled:flags.4?true unconfirmed:flags.5?true sim_bind_primary:flags.6?true hash:long device_model:string platform:string system_version:string api_id:int app_name:string app_version:string date_created:int date_active:int ip:string country:string region:string = Authorization;
- feed.feedMessages#dcf754b9 flags:# max_position:flags.0?FeedPosition min_position:flags.1?FeedPosition read_max_position:flags.2?FeedPosition messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = feed.FeedMessages;
+ feed.feedMessages#b5704d14 flags:# settings:FeedSettings max_position:flags.0?FeedPosition min_position:flags.1?FeedPosition read_max_position:flags.2?FeedPosition messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = feed.FeedMessages;
- feed.feedMessagesNotModified#db1a3503 = feed.FeedMessages;
+ feed.feedMessagesNotModified#c7a196e2 settings:FeedSettings = feed.FeedMessages;
```

[`authorization`](../../constructor/authorization/README.md)

## Types `+10`

### Added 10

`account.SimBindChallenge` , `account.SimBindState` , `feed.HiddenChannel` , `feed.HiddenChannels` , `FeedSettings` , `FeedSourcesSettings` , `InputFeedPost` , `InputSimBindDiagnosticEvent` , `InputSimBindDiagnosticSubscription` , `InputSimInfo`
