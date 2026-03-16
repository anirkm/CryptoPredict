--
-- PostgreSQL database dump
--

-- Dumped from database version 17.4 (Ubuntu 17.4-1.pgdg24.10+2)
-- Dumped by pg_dump version 17.4 (Ubuntu 17.4-1.pgdg24.10+2)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: refresh_user_rankings(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.refresh_user_rankings() RETURNS void
    LANGUAGE plpgsql
    AS $$
DECLARE
    r RECORD;
    total_buy NUMERIC;
    total_sell NUMERIC;
BEGIN
    -- Nettoyer les classements actuels
    TRUNCATE TABLE user_roi_ranking;
    TRUNCATE TABLE user_profit_ranking;

    -- Boucler sur chaque utilisateur présent dans trades
    FOR r IN SELECT DISTINCT user_id FROM trades LOOP
        -- Total coût (achat)
        SELECT COALESCE(SUM(amount * price), 0) INTO total_buy
        FROM trades WHERE user_id = r.user_id AND type = 'buy';

        -- Total revenu (vente)
        SELECT COALESCE(SUM(amount * price), 0) INTO total_sell
        FROM trades WHERE user_id = r.user_id AND type = 'sell';

        -- Insertion dans user_roi_ranking s'il y a des achats
        IF total_buy > 0 THEN
            INSERT INTO user_roi_ranking(user_id, roi, total_cost, total_return, updated_at)
            VALUES (
                r.user_id,
                ROUND(((total_sell - total_buy)::numeric / total_buy) * 100, 2),
                total_buy,
                total_sell,
                NOW()
            );
        END IF;

        -- Insertion dans user_profit_ranking
        INSERT INTO user_profit_ranking(user_id, net_profit, total_cost, total_return, updated_at)
        VALUES (
            r.user_id,
            total_sell - total_buy,
            total_buy,
            total_sell,
            NOW()
        );
    END LOOP;

    -- Mise à jour des classements avec un rang calculé (ordre décroissant)
    UPDATE user_roi_ranking u
    SET classement = rnk
    FROM (
       SELECT user_id, RANK() OVER (ORDER BY roi DESC) AS rnk
       FROM user_roi_ranking
    ) ranked
    WHERE u.user_id = ranked.user_id;

    UPDATE user_profit_ranking u
    SET classement = rnk
    FROM (
       SELECT user_id, RANK() OVER (ORDER BY net_profit DESC) AS rnk
       FROM user_profit_ranking
    ) ranked
    WHERE u.user_id = ranked.user_id;
END;
$$;


ALTER FUNCTION public.refresh_user_rankings() OWNER TO postgres;

--
-- Name: trg_refresh_user_rankings(); Type: FUNCTION; Schema: public; Owner: postgres
--

CREATE FUNCTION public.trg_refresh_user_rankings() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
BEGIN
    PERFORM refresh_user_rankings();
    RETURN NULL;
END;
$$;


ALTER FUNCTION public.trg_refresh_user_rankings() OWNER TO postgres;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: api_keys; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.api_keys (
    id integer NOT NULL,
    user_id integer NOT NULL,
    api_key character varying(255) NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    is_active boolean DEFAULT true,
    name character varying(100),
    permissions jsonb DEFAULT '["read"]'::jsonb,
    metadata jsonb
);


ALTER TABLE public.api_keys OWNER TO postgres;

--
-- Name: api_keys_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.api_keys_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.api_keys_id_seq OWNER TO postgres;

--
-- Name: api_keys_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.api_keys_id_seq OWNED BY public.api_keys.id;


--
-- Name: crypto; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.crypto (
    id integer NOT NULL,
    mapped_instrument character varying(50) NOT NULL,
    base_quote character varying(10) NOT NULL,
    image_url character varying(255),
    market_cap numeric(24,8)
);


ALTER TABLE public.crypto OWNER TO postgres;

--
-- Name: crypto_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.crypto_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.crypto_id_seq OWNER TO postgres;

--
-- Name: crypto_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.crypto_id_seq OWNED BY public.crypto.id;


--
-- Name: crypto_prices; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.crypto_prices (
    id integer NOT NULL,
    "timestamp" timestamp without time zone NOT NULL,
    open numeric(18,8) NOT NULL,
    high numeric(18,8) NOT NULL,
    low numeric(18,8) NOT NULL,
    close numeric(18,8) NOT NULL,
    total_trades integer NOT NULL,
    total_trades_buy integer NOT NULL,
    total_trades_sell integer NOT NULL,
    volume numeric(24,8) NOT NULL,
    volume_buy numeric(24,8) NOT NULL,
    volume_sell numeric(24,8) NOT NULL,
    crypto_id integer NOT NULL
);


ALTER TABLE public.crypto_prices OWNER TO postgres;

--
-- Name: crypto_prices_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.crypto_prices_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.crypto_prices_id_seq OWNER TO postgres;

--
-- Name: crypto_prices_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.crypto_prices_id_seq OWNED BY public.crypto_prices.id;


--
-- Name: login_history; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.login_history (
    id integer NOT NULL,
    user_id integer NOT NULL,
    "timestamp" timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    ip_address character varying(45) NOT NULL,
    device character varying(255),
    browser character varying(255),
    location character varying(255)
);


ALTER TABLE public.login_history OWNER TO postgres;

--
-- Name: login_history_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.login_history_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.login_history_id_seq OWNER TO postgres;

--
-- Name: login_history_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.login_history_id_seq OWNED BY public.login_history.id;


--
-- Name: password_resets; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.password_resets (
    id integer NOT NULL,
    user_id integer NOT NULL,
    token character varying(255) NOT NULL,
    expires_at timestamp without time zone NOT NULL
);


ALTER TABLE public.password_resets OWNER TO postgres;

--
-- Name: password_resets_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.password_resets_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.password_resets_id_seq OWNER TO postgres;

--
-- Name: password_resets_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.password_resets_id_seq OWNED BY public.password_resets.id;


--
-- Name: trades; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.trades (
    id integer NOT NULL,
    user_id integer NOT NULL,
    type character varying(10),
    amount numeric(18,8) NOT NULL,
    price numeric(18,8) NOT NULL,
    crypto_id integer NOT NULL,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    total_value numeric(18,8) GENERATED ALWAYS AS ((amount * price)) STORED,
    CONSTRAINT check_positive_amount CHECK ((amount > (0)::numeric)),
    CONSTRAINT check_positive_price CHECK ((price > (0)::numeric)),
    CONSTRAINT trades_type_check CHECK (((type)::text = ANY ((ARRAY['buy'::character varying, 'sell'::character varying])::text[])))
);


ALTER TABLE public.trades OWNER TO postgres;

--
-- Name: trades_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.trades_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.trades_id_seq OWNER TO postgres;

--
-- Name: trades_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.trades_id_seq OWNED BY public.trades.id;


--
-- Name: user_preferences; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.user_preferences (
    id integer NOT NULL,
    user_id integer NOT NULL,
    security_alerts boolean DEFAULT true,
    trade_confirmations boolean DEFAULT true,
    price_alerts boolean DEFAULT false,
    market_news boolean DEFAULT true,
    promotional_offers boolean DEFAULT false,
    enable_push boolean DEFAULT true,
    dnd_start integer DEFAULT 22,
    dnd_end integer DEFAULT 8,
    default_currency character varying(10) DEFAULT 'USD'::character varying,
    date_format character varying(20) DEFAULT 'DD/MM/YYYY'::character varying
);


ALTER TABLE public.user_preferences OWNER TO postgres;

--
-- Name: user_preferences_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.user_preferences_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.user_preferences_id_seq OWNER TO postgres;

--
-- Name: user_preferences_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.user_preferences_id_seq OWNED BY public.user_preferences.id;


--
-- Name: user_profit_ranking; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.user_profit_ranking (
    user_id integer NOT NULL,
    net_profit numeric(18,8),
    total_cost numeric(18,8),
    total_return numeric(18,8),
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    classement integer
);


ALTER TABLE public.user_profit_ranking OWNER TO postgres;

--
-- Name: user_roi_ranking; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.user_roi_ranking (
    user_id integer NOT NULL,
    roi numeric(10,2),
    total_cost numeric(18,8),
    total_return numeric(18,8),
    updated_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    classement integer
);


ALTER TABLE public.user_roi_ranking OWNER TO postgres;

--
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id integer NOT NULL,
    email character varying(255) NOT NULL,
    password character varying(255) NOT NULL,
    failed_attempts integer DEFAULT 0,
    is_locked boolean DEFAULT false,
    is_admin boolean DEFAULT false,
    created_at timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    username character varying(50),
    bio text,
    avatar character varying(255)
);


ALTER TABLE public.users OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER SEQUENCE public.users_id_seq OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: api_keys id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.api_keys ALTER COLUMN id SET DEFAULT nextval('public.api_keys_id_seq'::regclass);


--
-- Name: crypto id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.crypto ALTER COLUMN id SET DEFAULT nextval('public.crypto_id_seq'::regclass);


--
-- Name: crypto_prices id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.crypto_prices ALTER COLUMN id SET DEFAULT nextval('public.crypto_prices_id_seq'::regclass);


--
-- Name: login_history id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.login_history ALTER COLUMN id SET DEFAULT nextval('public.login_history_id_seq'::regclass);


--
-- Name: password_resets id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_resets ALTER COLUMN id SET DEFAULT nextval('public.password_resets_id_seq'::regclass);


--
-- Name: trades id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.trades ALTER COLUMN id SET DEFAULT nextval('public.trades_id_seq'::regclass);


--
-- Name: user_preferences id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_preferences ALTER COLUMN id SET DEFAULT nextval('public.user_preferences_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: api_keys api_keys_api_key_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.api_keys
    ADD CONSTRAINT api_keys_api_key_key UNIQUE (api_key);


--
-- Name: api_keys api_keys_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.api_keys
    ADD CONSTRAINT api_keys_pkey PRIMARY KEY (id);


--
-- Name: crypto crypto_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.crypto
    ADD CONSTRAINT crypto_pkey PRIMARY KEY (id);


--
-- Name: crypto_prices crypto_prices_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.crypto_prices
    ADD CONSTRAINT crypto_prices_pkey PRIMARY KEY (id);


--
-- Name: login_history login_history_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.login_history
    ADD CONSTRAINT login_history_pkey PRIMARY KEY (id);


--
-- Name: password_resets password_resets_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_resets
    ADD CONSTRAINT password_resets_pkey PRIMARY KEY (id);


--
-- Name: trades trades_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.trades
    ADD CONSTRAINT trades_pkey PRIMARY KEY (id);


--
-- Name: users uq_users_username; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT uq_users_username UNIQUE (username);


--
-- Name: user_preferences user_preferences_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_preferences
    ADD CONSTRAINT user_preferences_pkey PRIMARY KEY (id);


--
-- Name: user_profit_ranking user_profit_ranking_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_profit_ranking
    ADD CONSTRAINT user_profit_ranking_pkey PRIMARY KEY (user_id);


--
-- Name: user_roi_ranking user_roi_ranking_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_roi_ranking
    ADD CONSTRAINT user_roi_ranking_pkey PRIMARY KEY (user_id);


--
-- Name: users users_email_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_key UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: idx_crypto_prices_crypto_id_timestamp; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_crypto_prices_crypto_id_timestamp ON public.crypto_prices USING btree (crypto_id, "timestamp");


--
-- Name: idx_login_history_timestamp; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_login_history_timestamp ON public.login_history USING btree ("timestamp");


--
-- Name: idx_login_history_user_id; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_login_history_user_id ON public.login_history USING btree (user_id);


--
-- Name: idx_password_resets_expires_at; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_password_resets_expires_at ON public.password_resets USING btree (expires_at);


--
-- Name: idx_trades_crypto_id; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_trades_crypto_id ON public.trades USING btree (crypto_id);


--
-- Name: idx_trades_user_id_created_at; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX idx_trades_user_id_created_at ON public.trades USING btree (user_id, created_at DESC);


--
-- Name: trades trg_trades_refresh; Type: TRIGGER; Schema: public; Owner: postgres
--

CREATE TRIGGER trg_trades_refresh AFTER INSERT OR DELETE OR UPDATE ON public.trades FOR EACH STATEMENT EXECUTE FUNCTION public.trg_refresh_user_rankings();


--
-- Name: users trg_users_refresh; Type: TRIGGER; Schema: public; Owner: postgres
--

CREATE TRIGGER trg_users_refresh AFTER INSERT OR DELETE ON public.users FOR EACH STATEMENT EXECUTE FUNCTION public.trg_refresh_user_rankings();


--
-- Name: api_keys api_keys_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.api_keys
    ADD CONSTRAINT api_keys_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: crypto_prices crypto_prices_crypto_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.crypto_prices
    ADD CONSTRAINT crypto_prices_crypto_id_fkey FOREIGN KEY (crypto_id) REFERENCES public.crypto(id) ON DELETE CASCADE;


--
-- Name: crypto_prices fk_crypto_prices_crypto; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.crypto_prices
    ADD CONSTRAINT fk_crypto_prices_crypto FOREIGN KEY (crypto_id) REFERENCES public.crypto(id) ON DELETE CASCADE;


--
-- Name: login_history fk_login_history_user; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.login_history
    ADD CONSTRAINT fk_login_history_user FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: password_resets fk_password_resets_user; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_resets
    ADD CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: trades fk_trades_crypto; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.trades
    ADD CONSTRAINT fk_trades_crypto FOREIGN KEY (crypto_id) REFERENCES public.crypto(id);


--
-- Name: trades fk_trades_user; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.trades
    ADD CONSTRAINT fk_trades_user FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: user_preferences fk_user_preferences_user; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_preferences
    ADD CONSTRAINT fk_user_preferences_user FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: user_profit_ranking fk_user_profit_ranking_user; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_profit_ranking
    ADD CONSTRAINT fk_user_profit_ranking_user FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: user_roi_ranking fk_user_roi_ranking_user; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_roi_ranking
    ADD CONSTRAINT fk_user_roi_ranking_user FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: login_history login_history_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.login_history
    ADD CONSTRAINT login_history_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: password_resets password_resets_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_resets
    ADD CONSTRAINT password_resets_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: trades trades_crypto_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.trades
    ADD CONSTRAINT trades_crypto_id_fkey FOREIGN KEY (crypto_id) REFERENCES public.crypto(id) ON DELETE CASCADE;


--
-- Name: trades trades_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.trades
    ADD CONSTRAINT trades_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: user_preferences user_preferences_user_id_fkey; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_preferences
    ADD CONSTRAINT user_preferences_user_id_fkey FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--