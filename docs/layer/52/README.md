[Overview](../../README.md) / [Layers](../../layers.md) / Layer 52

# Layer 52

Compared with layer 51

* Date : 2016-04-29
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/af248a6714a112985f5c421401ccd1970815777f/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 51](../../layer/51/README.md)
* Next : [Layer 53](../../layer/53/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/52/](https://tl.liveproto.dev/layer/52/)

## Methods `+3`

### Added 3

```diff
+ contacts.getTopPeers#d4982db5 flags:# correspondents:flags.0?true bots_pm:flags.1?true bots_inline:flags.2?true groups:flags.10?true channels:flags.15?true offset:int limit:int hash:int = contacts.TopPeers;
+ contacts.resetTopPeerRating#1ae373ac category:TopPeerCategory peer:InputPeer = Bool;
+ messages.getPeerDialogs#19250887 peer:Vector<InputPeer> = messages.PeerDialogs;
```

[`contacts.getTopPeers`](../../method/contacts.getTopPeers/README.md) , [`contacts.resetTopPeerRating`](../../method/contacts.resetTopPeerRating/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md)

## Constructors `+12 ~1`

### Added 12

```diff
+ contacts.topPeers#70b772a8 categories:Vector<TopPeerCategoryPeers> chats:Vector<Chat> users:Vector<User> = contacts.TopPeers;
+ contacts.topPeersNotModified#de266ef5 = contacts.TopPeers;
+ inputMessageEntityMentionName#208e68c9 offset:int length:int user_id:InputUser = MessageEntity;
+ messageEntityMentionName#352dca58 offset:int length:int user_id:int = MessageEntity;
+ messages.peerDialogs#3371c354 dialogs:Vector<Dialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> state:updates.State = messages.PeerDialogs;
+ topPeer#edcdc05b peer:Peer rating:double = TopPeer;
+ topPeerCategoryBotsInline#148677e2 = TopPeerCategory;
+ topPeerCategoryBotsPM#ab661b5b = TopPeerCategory;
+ topPeerCategoryChannels#161d9628 = TopPeerCategory;
+ topPeerCategoryCorrespondents#637b7ed = TopPeerCategory;
+ topPeerCategoryGroups#bd17a14a = TopPeerCategory;
+ topPeerCategoryPeers#fb834291 category:TopPeerCategory count:int peers:Vector<TopPeer> = TopPeerCategoryPeers;
```

[`contacts.topPeers`](../../constructor/contacts.topPeers/README.md) , [`contacts.topPeersNotModified`](../../constructor/contacts.topPeersNotModified/README.md) , [`inputMessageEntityMentionName`](../../constructor/inputMessageEntityMentionName/README.md) , [`messageEntityMentionName`](../../constructor/messageEntityMentionName/README.md) , [`messages.peerDialogs`](../../constructor/messages.peerDialogs/README.md) , [`topPeer`](../../constructor/topPeer/README.md) , [`topPeerCategoryBotsInline`](../../constructor/topPeerCategoryBotsInline/README.md) , [`topPeerCategoryBotsPM`](../../constructor/topPeerCategoryBotsPM/README.md) , [`topPeerCategoryChannels`](../../constructor/topPeerCategoryChannels/README.md) , [`topPeerCategoryCorrespondents`](../../constructor/topPeerCategoryCorrespondents/README.md) , [`topPeerCategoryGroups`](../../constructor/topPeerCategoryGroups/README.md) , [`topPeerCategoryPeers`](../../constructor/topPeerCategoryPeers/README.md)

### Changed 1

```diff
- config#317ceef4 date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int disabled_features:Vector<DisabledFeature> = Config;
+ config#c9411388 date:int expires:int test_mode:Bool this_dc:int dc_options:Vector<DcOption> chat_size_max:int megagroup_size_max:int forwarded_count_max:int online_update_period_ms:int offline_blur_timeout_ms:int offline_idle_timeout_ms:int online_cloud_timeout_ms:int notify_cloud_delay_ms:int notify_default_delay_ms:int chat_big_size:int push_chat_period_ms:int push_chat_limit:int saved_gifs_limit:int edit_time_limit:int rating_e_decay:int disabled_features:Vector<DisabledFeature> = Config;
```

[`config`](../../constructor/config/README.md)

## Types `+5`

### Added 5

[`contacts.TopPeers`](../../type/contacts.TopPeers/README.md) , [`messages.PeerDialogs`](../../type/messages.PeerDialogs/README.md) , [`TopPeer`](../../type/TopPeer/README.md) , [`TopPeerCategory`](../../type/TopPeerCategory/README.md) , [`TopPeerCategoryPeers`](../../type/TopPeerCategoryPeers/README.md)
