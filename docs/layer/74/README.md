[Overview](../../README.md) / [Layers](../../layers.md) / Layer 74

# Layer 74

Compared with layer 73

* Date : 2018-02-08
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/05e36a064ff038d1a20b4d1ae5a7fc350e4b70ca/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 73](../../layer/73/README.md)
* Next : [Layer 75](../../layer/75/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/74/](https://tl.liveproto.dev/layer/74/)

## Methods `~3`

### Changed 3

```diff
- account.registerDevice#637ea878 token_type:int token:string = Bool;
+ account.registerDevice#1389cc token_type:int token:string app_sandbox:Bool other_uids:Vector<int> = Bool;
- account.unregisterDevice#65c55b40 token_type:int token:string = Bool;
+ account.unregisterDevice#3076c4bf token_type:int token:string other_uids:Vector<int> = Bool;
- channels.exportMessageLink#c846d22d channel:InputChannel id:int = ExportedMessageLink;
+ channels.exportMessageLink#ceb77163 channel:InputChannel id:int grouped:Bool = ExportedMessageLink;
```

[`account.registerDevice`](../../method/account.registerDevice/README.md) , [`account.unregisterDevice`](../../method/account.unregisterDevice/README.md) , [`channels.exportMessageLink`](../../method/channels.exportMessageLink/README.md)

## Constructors `~4`

### Changed 4

```diff
- channelAdminRights#5d7ceba5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true invite_link:flags.6?true pin_messages:flags.7?true add_admins:flags.9?true = ChannelAdminRights;
+ channelAdminRights#5d7ceba5 flags:# change_info:flags.0?true post_messages:flags.1?true edit_messages:flags.2?true delete_messages:flags.3?true ban_users:flags.4?true invite_users:flags.5?true invite_link:flags.6?true pin_messages:flags.7?true add_admins:flags.9?true manage_call:flags.10?true = ChannelAdminRights;
- contacts.found#1aa1f784 results:Vector<Peer> chats:Vector<Chat> users:Vector<User> = contacts.Found;
+ contacts.found#b3134d9d my_results:Vector<Peer> results:Vector<Peer> chats:Vector<Chat> users:Vector<User> = contacts.Found;
- exportedMessageLink#1f486803 link:string = ExportedMessageLink;
+ exportedMessageLink#5dab1af4 link:string html:string = ExportedMessageLink;
- inputPaymentCredentialsAndroidPay#795667a6 payment_token:DataJSON = InputPaymentCredentials;
+ inputPaymentCredentialsAndroidPay#ca05d50e payment_token:DataJSON google_transaction_id:string = InputPaymentCredentials;
```

[`contacts.found`](../../constructor/contacts.found/README.md) , [`exportedMessageLink`](../../constructor/exportedMessageLink/README.md)
