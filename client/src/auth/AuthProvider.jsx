import { useEffect, useReducer } from "react"
import { AuthContext } from "./AuthContext"
import { authReducer } from "./authReduces"
import { types } from "../types/types";
import HTTP from "../api/http";

const init = () => {
    return {
        logged: false,
        user: null,
    }
}
export const AuthProvider = ({ children }) => {
    const [authState, dispatch] = useReducer(authReducer, {}, init)

    useEffect(() => {
        HTTP.post('/Session')
            .then(({ data }) => {
                if (data?.user) {
                    dispatch({ type: types.login, payload: { ...data.user, logged: true } });
                }
            })
            .catch(() => dispatch({ type: types.logout }));
    }, []);

    const Log = (Nombre = "", id = 0, img = "", tipoUser = 1, google = 0, logged = true,Empresa=null) => {
        const user = { id, Nombre, img, logged, tipoUser, google,Empresa }
        const action = {
            type: types.login,
            payload: user
        }
        dispatch(action)
    }
    const LogOut = () => {
        HTTP.post('/Logout').catch(() => undefined);
        const action = { type: types.logout };
        dispatch(action)
    }
    return (
        <AuthContext.Provider value={{
            ...authState,
            //Metodos
            Log,
            LogOut
        }}>
            {children}
        </AuthContext.Provider>
    )
}
