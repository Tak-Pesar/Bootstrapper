[Overview](../../README.md) / [Layers](../../layers.md) / Layer 27

# Layer 27

Compared with layer 25

* Date : 2015-04-07
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/9ede565a005311f54f77eb1c63d72aa03527d22a/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 25](../../layer/25/README.md)
* Next : [Layer 28](../../layer/28/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/27/](https://tl.liveproto.dev/layer/27/)

## Methods `+7 ~10 -1`

### Added 7

```diff
+ account.getAuthorizations#e320c158 = account.Authorizations;
+ account.getPasswordSettings#bc8d11bb current_password_hash:bytes = account.PasswordSettings;
+ account.resetAuthorization#df77f3bc hash:long = Bool;
+ account.updatePasswordSettings#fa7c4b86 current_password_hash:bytes new_settings:account.PasswordInputSettings = Bool;
+ auth.recoverPassword#4ea56e92 code:string = auth.Authorization;
+ auth.requestPasswordRecovery#d897bc66 = auth.PasswordRecovery;
+ messages.getWebPagePreview#25223e24 message:string = MessageMedia;
```

[`account.getAuthorizations`](../../method/account.getAuthorizations/README.md) , [`account.getPasswordSettings`](../../method/account.getPasswordSettings/README.md) , [`account.resetAuthorization`](../../method/account.resetAuthorization/README.md) , [`account.updatePasswordSettings`](../../method/account.updatePasswordSettings/README.md) , [`auth.recoverPassword`](../../method/auth.recoverPassword/README.md) , [`auth.requestPasswordRecovery`](../../method/auth.requestPasswordRecovery/README.md) , [`messages.getWebPagePreview`](../../method/messages.getWebPagePreview/README.md)

### Changed 10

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
- messages.forwardMessage#3f3f4f2 peer:InputPeer id:int random_id:long = messages.StatedMessage;
+ messages.forwardMessage#33963bf9 peer:InputPeer id:int random_id:long = Updates;
- messages.forwardMessages#ded42045 peer:InputPeer id:Vector<int> random_id:Vector<long> = messages.StatedMessages;
+ messages.forwardMessages#55e1728d peer:InputPeer id:Vector<int> random_id:Vector<long> = Updates;
- messages.sendBroadcast#41bb0972 contacts:Vector<InputUser> message:string media:InputMedia = messages.StatedMessages;
+ messages.sendBroadcast#bf73f4da contacts:Vector<InputUser> random_id:Vector<long> message:string media:InputMedia = Updates;
- messages.sendMedia#fcee7fc0 peer:InputPeer reply_to_msg_id:int media:InputMedia random_id:long = messages.StatedMessage;
+ messages.sendMedia#2d7923b1 flags:# peer:InputPeer reply_to_msg_id:flags.0?int media:InputMedia random_id:long = Updates;
- messages.sendMessage#1ca852a1 peer:InputPeer reply_to_msg_id:int message:string random_id:long = messages.SentMessage;
+ messages.sendMessage#9add8f26 flags:# peer:InputPeer reply_to_msg_id:flags.0?int message:string random_id:long = messages.SentMessage;
```

[`messages.addChatUser`](../../method/messages.addChatUser/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChatUser`](../../method/messages.deleteChatUser/README.md) , [`messages.editChatPhoto`](../../method/messages.editChatPhoto/README.md) , [`messages.editChatTitle`](../../method/messages.editChatTitle/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md)

### Removed 1

```diff
- account.setPassword#dd2a4d8f current_password_hash:bytes new_salt:bytes new_password_hash:bytes hint:string = Bool;
```

## Constructors `+12 ~5 -4`

### Added 12

```diff
+ account.authorizations#1250abde authorizations:Vector<Authorization> = account.Authorizations;
+ account.passwordInputSettings#bcfc532c flags:# new_salt:flags.0?bytes new_password_hash:flags.0?bytes hint:flags.0?string email:flags.1?string = account.PasswordInputSettings;
+ account.passwordSettings#b7b72ab3 email:string = account.PasswordSettings;
+ auth.passwordRecovery#137948a5 email_pattern:string = auth.PasswordRecovery;
+ authorization#7bf2e6f6 hash:long flags:int device_model:string platform:string system_version:string api_id:int app_name:string app_version:string date_created:int date_active:int ip:string country:string region:string = Authorization;
+ error#c4b9f9bb code:int text:string = Error;
+ messageMediaWebPage#a32dd600 webpage:WebPage = MessageMedia;
+ null#56730bcc = Null;
+ updateWebPage#2cc36971 webpage:WebPage = Update;
+ webPage#a31ea0b5 flags:# id:long url:string display_url:string type:flags.0?string site_name:flags.1?string title:flags.2?string description:flags.3?string photo:flags.4?Photo embed_url:flags.5?string embed_type:flags.5?string embed_width:flags.6?int embed_height:flags.6?int duration:flags.7?int author:flags.8?string = WebPage;
+ webPageEmpty#eb1477e8 id:long = WebPage;
+ webPagePending#c586da1c id:long date:int = WebPage;
```

[`account.authorizations`](../../constructor/account.authorizations/README.md) , [`account.passwordInputSettings`](../../constructor/account.passwordInputSettings/README.md) , [`account.passwordSettings`](../../constructor/account.passwordSettings/README.md) , [`auth.passwordRecovery`](../../constructor/auth.passwordRecovery/README.md) , [`authorization`](../../constructor/authorization/README.md) , [`error`](../../constructor/error/README.md) , [`messageMediaWebPage`](../../constructor/messageMediaWebPage/README.md) , [`null`](../../constructor/null/README.md) , [`updateWebPage`](../../constructor/updateWebPage/README.md) , [`webPage`](../../constructor/webPage/README.md) , [`webPageEmpty`](../../constructor/webPageEmpty/README.md) , [`webPagePending`](../../constructor/webPagePending/README.md)

### Changed 5

```diff
- account.noPassword#5770e7a9 new_salt:bytes = account.Password;
+ account.noPassword#96dabc18 new_salt:bytes email_unconfirmed_pattern:string = account.Password;
- account.password#739e5f72 current_salt:bytes new_salt:bytes hint:string = account.Password;
+ account.password#7c18141c current_salt:bytes new_salt:bytes hint:string has_recovery:Bool email_unconfirmed_pattern:string = account.Password;
- config#3e6f732a date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int broadcast_size_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int disabled_features:Vector<DisabledFeature> = Config;
+ config#68bac247 date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int broadcast_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int disabled_features:Vector<DisabledFeature> = Config;
- messages.sentMessage#900eac40 id:int date:int pts:int pts_count:int = messages.SentMessage;
+ messages.sentMessage#4c3d47f3 id:int date:int media:MessageMedia pts:int pts_count:int = messages.SentMessage;
- messages.sentMessageLink#e923400d id:int date:int pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.SentMessage;
+ messages.sentMessageLink#35a1a663 id:int date:int media:MessageMedia pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.SentMessage;
```

[`account.password`](../../constructor/account.password/README.md) , [`config`](../../constructor/config/README.md)

### Removed 4

```diff
- messages.statedMessage#96240c6a message:Message chats:Vector<Chat> users:Vector<User> pts:int pts_count:int = messages.StatedMessage;
- messages.statedMessageLink#948a288 message:Message chats:Vector<Chat> users:Vector<User> pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.StatedMessage;
- messages.statedMessages#7d84b48 messages:Vector<Message> chats:Vector<Chat> users:Vector<User> pts:int pts_count:int = messages.StatedMessages;
- messages.statedMessagesLinks#51be5d19 messages:Vector<Message> chats:Vector<Chat> users:Vector<User> pts:int pts_count:int links:Vector<contacts.Link> seq:int = messages.StatedMessages;
```

## Types `+8 -2`

### Added 8

[`account.Authorizations`](../../type/account.Authorizations/README.md) , [`account.PasswordInputSettings`](../../type/account.PasswordInputSettings/README.md) , [`account.PasswordSettings`](../../type/account.PasswordSettings/README.md) , [`auth.PasswordRecovery`](../../type/auth.PasswordRecovery/README.md) , [`Authorization`](../../type/Authorization/README.md) , [`Error`](../../type/Error/README.md) , [`Null`](../../type/Null/README.md) , [`WebPage`](../../type/WebPage/README.md)

### Removed 2

`messages.StatedMessage` , `messages.StatedMessages`
