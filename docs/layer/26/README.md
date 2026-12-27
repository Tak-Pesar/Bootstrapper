[Overview](../../README.md) / [Layers](../../layers.md) / Layer 26

# Layer 26

Compared with layer 25

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/26.json)
* Files : `26.json`
* Previous : [Layer 25](../../layer/25/README.md)
* Next : [Layer 27](../../layer/27/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/26/](https://tl.liveproto.dev/layer/26/)

Layer 26 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Methods `+3 ~8`

### Added 3

```diff
+ account.getAuthorizations#e320c158 = account.Authorizations;
+ account.resetAuthorization#df77f3bc hash:long = Bool;
+ messages.getWebPagePreview#25223e24 message:string = MessageMedia;
```

[`account.getAuthorizations`](../../method/account.getAuthorizations/README.md) , [`account.resetAuthorization`](../../method/account.resetAuthorization/README.md) , [`messages.getWebPagePreview`](../../method/messages.getWebPagePreview/README.md)

### Changed 8

```diff
- messages.addChatUser#2ee9ee9e chat_id:int user_id:InputUser fwd_limit:int = messages.StatedMessage;
+ messages.addChatUser#f9a0aa09 chat_id:int user_id:InputUser fwd_limit:int = Updates;
- messages.createChat#419d9aee users:Vector<InputUser> title:string = messages.StatedMessage;
+ messages.createChat#9cb126e users:Vector<InputUser> title:string = Updates;
- messages.deleteChatUser#c3c5cd23 chat_id:int user_id:InputUser = messages.StatedMessage;
+ messages.deleteChatUser#e0611f16 chat_id:int user_id:InputUser = Updates;
- messages.editChatPhoto#d881821d chat_id:int photo:InputChatPhoto = messages.StatedMessage;
+ messages.editChatPhoto#ca4c79d8 chat_id:int photo:InputChatPhoto = Updates;
- messages.editChatTitle#b4bc68b5 chat_id:int title:string = messages.StatedMessage;
+ messages.editChatTitle#dc452855 chat_id:int title:string = Updates;
- messages.forwardMessages#ded42045 peer:InputPeer id:Vector<int> random_id:Vector<long> = messages.StatedMessages;
+ messages.forwardMessages#55e1728d peer:InputPeer id:Vector<int> random_id:Vector<long> = Updates;
- messages.sendMedia#fcee7fc0 peer:InputPeer reply_to_msg_id:int media:InputMedia random_id:long = messages.StatedMessage;
+ messages.sendMedia#2d7923b1 flags:# peer:InputPeer reply_to_msg_id:flags.0?int media:InputMedia random_id:long = Updates;
- messages.sendMessage#1ca852a1 peer:InputPeer reply_to_msg_id:int message:string random_id:long = messages.SentMessage;
+ messages.sendMessage#9add8f26 flags:# no_webpage:flags.1?true peer:InputPeer reply_to_msg_id:flags.0?int message:string random_id:long = messages.SentMessage;
```

[`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChatUser`](../../method/messages.deleteChatUser/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md) , [`messages.editChatTitle`](../../method/messages.editChatTitle/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md)

## Constructors `+7 ~3 -4`

### Added 7

```diff
+ account.authorizations#1250abde authorizations:Vector<Authorization> = account.Authorizations;
+ authorization#7bf2e6f6 hash:long flags:int device_model:string platform:string system_version:string api_id:int app_name:string app_version:string date_created:int date_active:int ip:string country:string region:string = Authorization;
+ messageMediaWebPage#a32dd600 webpage:WebPage = MessageMedia;
+ updateWebPage#2cc36971 webpage:WebPage = Update;
+ webPage#a31ea0b5 flags:# id:long url:string display_url:string type:flags.0?string site_name:flags.1?string title:flags.2?string description:flags.3?string photo:flags.4?Photo embed_url:flags.5?string embed_type:flags.5?string embed_width:flags.6?int embed_height:flags.6?int duration:flags.7?int author:flags.8?string = WebPage;
+ webPageEmpty#eb1477e8 id:long = WebPage;
+ webPagePending#c586da1c id:long date:int = WebPage;
```

[`account.authorizations`](../../constructor/account.authorizations/README.md) , [`authorization`](../../constructor/authorization/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`updateWebPage`](../../constructor/updateWebPage/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`webPageEmpty`](../../constructor/webPageEmpty/README.md) , [`webPagePending`](../../constructor/webPagePending/README.md)

### Changed 3

```diff
- config#3e6f732a date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int broadcast_size_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int disabled_features:Vector<DisabledFeature> = Config;
+ config#68bac247 date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int broadcast_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int disabled_features:Vector<DisabledFeature> = Config;
- messages.sentMessage#900eac40 id:int date:int pts:int pts_count:int = messages.SentMessage;
+ messages.sentMessage#4c3d47f3 id:int date:int media:MessageMedia pts:int pts_count:int = messages.SentMessage;
- messages.sentMessageLink#e923400d id:int date:int pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.SentMessage;
+ messages.sentMessageLink#35a1a663 id:int date:int media:MessageMedia pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.SentMessage;
```

[`config`](../../constructor/config/README.md)

### Removed 4

```diff
- messages.statedMessage#96240c6a message:Message chats:Vector<Chat> users:Vector<User> pts:int pts_count:int = messages.StatedMessage;
- messages.statedMessageLink#948a288 message:Message chats:Vector<Chat> users:Vector<User> pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.StatedMessage;
- messages.statedMessages#7d84b48 messages:Vector<Message> chats:Vector<Chat> users:Vector<User> pts:int pts_count:int = messages.StatedMessages;
- messages.statedMessagesLinks#51be5d19 messages:Vector<Message> chats:Vector<Chat> users:Vector<User> pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.StatedMessages;
```

## Types `+3 -2`

### Added 3

[`account.Authorizations`](../../type/account.Authorizations/README.md) , [`Authorization`](../../type/Authorization/README.md) , [`WebPage`](../../type/WebPage/README.md)

### Removed 2

`messages.StatedMessage` , `messages.StatedMessages`
